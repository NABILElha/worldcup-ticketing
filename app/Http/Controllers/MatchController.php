<?php

namespace App\Http\Controllers;

use App\Models\SportMatch;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MatchController extends Controller
{
    /**
     * Display the public catalog of scheduled matches and smart recommendations.
     */
    public function index(Request $request): View
    {
        $matches = SportMatch::query()
            ->with(['stadium', 'matchZones.zone'])
            ->where('status', 'scheduled')
            ->orderBy('match_date', 'asc')
            ->get();

        $cities = $matches
            ->pluck('stadium.city')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $stages = $matches
            ->pluck('stage')
            ->filter()
            ->unique()
            ->values();

        $recommendedMatches = collect();

        if ($request->user()) {
            $recommendedMatches = $this->getRecommendationsForUser($request->user(), $matches);
        }

        return view('matches.index', compact(
            'matches',
            'recommendedMatches',
            'cities',
            'stages'
        ));
    }

    /**
     * Display match details, stadium info, and available zones.
     */
    public function show(SportMatch $match): View
    {
        $match->load([
            'stadium',
            'matchZones' => fn ($query) => $query->with('zone')->orderBy('price', 'desc'),
        ]);

        return view('matches.show', compact('match'));
    }

    /**
     * Prioritize scheduled matches matching the user's preferred city or previously booked teams.
     */
    private function getRecommendationsForUser($user, Collection $scheduledMatches): Collection
    {
        $preferredCity = $user->preferred_city ? mb_strtolower(trim($user->preferred_city)) : null;

        $bookedTeams = $user->orders()
            ->where('payment_status', 'paid')
            ->with('tickets.matchZone.sportMatch')
            ->get()
            ->flatMap(function ($order) {
                return $order->tickets->flatMap(function ($ticket) {
                    $bookedMatch = $ticket->matchZone?->sportMatch;

                    return $bookedMatch
                        ? [$bookedMatch->home_team, $bookedMatch->away_team]
                        : [];
                });
            })
            ->filter()
            ->map(fn (string $team) => mb_strtolower(trim($team)))
            ->unique()
            ->values()
            ->all();

        if (! $preferredCity && empty($bookedTeams)) {
            return collect();
        }

        return $scheduledMatches
            ->map(function (SportMatch $match) use ($preferredCity, $bookedTeams) {
                $score = 0;
                $reasons = [];

                $matchCity = $match->stadium?->city ? mb_strtolower(trim($match->stadium->city)) : null;
                if ($preferredCity && $matchCity === $preferredCity) {
                    $score += 2;
                    $reasons[] = 'Dans votre ville (' . $match->stadium->city . ')';
                }

                $homeTeam = mb_strtolower(trim($match->home_team));
                $awayTeam = mb_strtolower(trim($match->away_team));
                if (in_array($homeTeam, $bookedTeams, true) || in_array($awayTeam, $bookedTeams, true)) {
                    $score += 3;
                    $reasons[] = 'Équipe déjà suivie';
                }

                $match->setAttribute('recommendation_score', $score);
                $match->setAttribute('recommendation_reasons', $reasons);

                return $match;
            })
            ->filter(fn (SportMatch $match) => $match->getAttribute('recommendation_score') > 0)
            ->sortByDesc(fn (SportMatch $match) => $match->getAttribute('recommendation_score'))
            ->take(3)
            ->values();
    }
}