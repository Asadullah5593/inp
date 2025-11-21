@extends('site.layouts.app')

@push('style')
    <link rel="stylesheet" href="{{ asset('css/stylefinal.css') }}">
    <title>Match Schedule</title>
    <style>
        .schedule-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .match-type-card {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            padding: 20px;
        }

        .match-type-card h2 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .series-container {
            margin-bottom: 20px;
        }

        .series-header {
            background: #ecf0f1;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .series-header h3 {
            color: #34495e;
            margin: 0;
        }

        .match-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
        }

        .match-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 15px;
            transition: transform 0.2s;
        }

        .match-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .match-card p {
            margin: 8px 0;
            color: #666;
        }

        .match-card p strong {
            color: #333;
        }

        .score-info {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 3px;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .match-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <div class="schedule-container">
        <h1>Match Schedule</h1>

        @if (isset($sportData['typeMatches']) && count($sportData['typeMatches']) > 0)
            @foreach ($sportData['typeMatches'] as $matchType)
                <div class="match-type-card">
                    <h2>{{ $matchType['matchType'] }}</h2>

                    @foreach ($matchType['seriesMatches'] as $seriesMatch)
                        @if (isset($seriesMatch['seriesAdWrapper']))
                            <div class="series-container">
                                <div class="series-header">
                                    <h3>{{ $seriesMatch['seriesAdWrapper']['seriesName'] }}</h3>
                                </div>
                                <div class="match-grid">
                                    @foreach ($seriesMatch['seriesAdWrapper']['matches'] as $match)
                                        <div class="match-card">
                                            <p><strong>{{ $match['matchInfo']['matchDesc'] }}</strong></p>
                                            <p>Format: {{ $match['matchInfo']['matchFormat'] }}</p>
                                            <p>Teams: {{ $match['matchInfo']['team1']['teamName'] }} vs 
                                                {{ $match['matchInfo']['team2']['teamName'] }}</p>
                                            <p>Venue: {{ $match['matchInfo']['venueInfo']['ground'] }}, 
                                                {{ $match['matchInfo']['venueInfo']['city'] }}</p>
                                            <p>Status: {{ $match['matchInfo']['status'] }}</p>
                                            <p>Start: {{ date('M d, Y H:i', $match['matchInfo']['startDate'] / 1000) }}</p>
                                            <p>End: {{ date('M d, Y H:i', $match['matchInfo']['endDate'] / 1000) }}</p>

                                            @if (isset($match['matchScore']))
                                                <div class="score-info">
                                                    <p><strong>Score:</strong></p>
                                                    <p>{{ $match['matchInfo']['team1']['teamName'] }}: 
                                                        {{ $match['matchScore']['team1Score']['inngs1']['runs'] }}/
                                                        {{ $match['matchScore']['team1Score']['inngs1']['wickets'] ?? 'N/A' }} 
                                                        ({{ $match['matchScore']['team1Score']['inngs1']['overs'] }} ov)</p>
                                                    <p>{{ $match['matchInfo']['team2']['teamName'] }}: 
                                                        {{ $match['matchScore']['team2Score']['inngs1']['runs'] ?? 'N/A' }}/
                                                        {{ $match['matchScore']['team2Score']['inngs1']['wickets'] ?? 'N/A' }} 
                                                        ({{ $match['matchScore']['team2Score']['inngs1']['overs'] ?? 'N/A' }} ov)</p>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        @else
            <div class="match-type-card">
                <p>No match data available at this time.</p>
            </div>
        @endif
    </div>
@endsection