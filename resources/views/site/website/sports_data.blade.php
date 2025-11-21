@extends('site.layouts.app')

@push('style')
    <link rel="stylesheet" href="{{ asset('css/stylefinal.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Match Schedule</title>
    <style>
        /* General Styles */
        .match-schedule {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        /* Collapsible Sections */
        .match-type {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }

        .match-type-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background-color: #f9f9f9;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .match-type-header:hover {
            background-color: #f1f1f1;
        }

        .match-type-header h2 {
            margin: 0;
            color: #333;
            font-size: 1.5rem;
        }

        .match-type-header i {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .match-type-header.collapsed i {
            transform: rotate(180deg);
        }

        .series-list {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s ease, padding 0.5s ease;
        }

        .series-list.expanded {
            max-height: 200000px !important;
            /* Fallback for large content */
            padding: 15px;
        }

        /* Grid Layout for Matches */
        .match-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            padding: 15px;
        }

        .match {
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 5px;
            background-color: #fafafa;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .match:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .match p {
            margin: 5px 0;
            color: #666;
            line-height: 1.6;
            /* Improved line spacing */
        }

        .match strong {
            color: #333;
        }

        .match-status {
            font-weight: bold;
            color: #e67e22;
        }

        .match-score {
            margin-top: 10px;
            padding: 10px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .match-score p {
            margin: 5px 0;
        }

        /* Loading State */
        .loading {
            text-align: center;
            padding: 20px;
            font-size: 1.2rem;
            color: #666;
        }

        /* Error State */
        .error {
            text-align: center;
            padding: 20px;
            color: #e74c3c;
            font-size: 1.2rem;
        }

        .series {
            background: #ecf0f1;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .series h3 {
            color: #34495e;
            margin: 0;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .match-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }

        @media (max-width: 480px) {
            .match-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <div class="match-schedule">
        <h1>Match Schedule</h1>

        @if (isset($sportData['typeMatches']))
            @foreach ($sportData['typeMatches'] as $matchType)
                <div class="match-type">
                    <div class="match-type-header" onclick="toggleCollapse(this)">
                        <h2>{{ $matchType['matchType'] }}</h2>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="series-list">
                        @foreach ($matchType['seriesMatches'] as $seriesMatch)
                            @if (isset($seriesMatch['seriesAdWrapper']))
                                <div class="series">
                                    <h3>{{ $seriesMatch['seriesAdWrapper']['seriesName'] }}</h3>
                                    <div class="match-grid">
                                        @foreach ($seriesMatch['seriesAdWrapper']['matches'] as $match)
                                            <div class="match">
                                                <p><strong>Match:</strong> {{ $match['matchInfo']['matchDesc'] }}</p>
                                                <p><strong>Format:</strong> {{ $match['matchInfo']['matchFormat'] }}</p>
                                                <p><strong>Teams:</strong> {{ $match['matchInfo']['team1']['teamName'] }} vs
                                                    {{ $match['matchInfo']['team2']['teamName'] }}</p>
                                                <p><strong>Venue:</strong> {{ $match['matchInfo']['venueInfo']['ground'] }},
                                                    {{ $match['matchInfo']['venueInfo']['city'] }}</p>
                                                <p class="match-status"><strong>Status:</strong>
                                                    {{ $match['matchInfo']['status'] }}</p>
                                                <p><strong>Start Date:</strong>
                                                    {{ \Carbon\Carbon::createFromTimestamp($match['matchInfo']['startDate'] / 1000)->format('M d, Y, h:i A') }}
                                                </p>
                                                <p><strong>End Date:</strong>
                                                    {{ \Carbon\Carbon::createFromTimestamp($match['matchInfo']['endDate'] / 1000)->format('M d, Y, h:i A') }}
                                                </p>

                                                @if (isset($match['matchScore']))
                                                    <div class="match-score">
                                                        <p><strong>Score:</strong></p>
                                                        <p>{{ $match['matchInfo']['team1']['teamName'] }}:
                                                            {{ $match['matchScore']['team1Score']['inngs1']['runs'] }}/{{ $match['matchScore']['team1Score']['inngs1']['wickets'] ?? 'N/A' }}
                                                            ({{ $match['matchScore']['team1Score']['inngs1']['overs'] }}
                                                            overs)
                                                        </p>
                                                        <p>{{ $match['matchInfo']['team2']['teamName'] }}:
                                                            {{ $match['matchScore']['team2Score']['inngs1']['runs'] ?? 'N/A' }}/{{ $match['matchScore']['team2Score']['inngs1']['wickets'] ?? 'N/A' }}
                                                            ({{ $match['matchScore']['team2Score']['inngs1']['overs'] ?? 'N/A' }}
                                                            overs)</p>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        @else
            <div class="error">No match data available.</div>
        @endif
    </div>

    <script>
        function toggleCollapse(header) {
            const seriesList = header.nextElementSibling;

            if (seriesList.classList.contains('expanded')) {
                // Collapse the section
                seriesList.style.maxHeight = `${seriesList.scrollHeight}px`; // Set to current height
                setTimeout(() => {
                    seriesList.style.maxHeight = '0';
                    seriesList.style.padding = '0';
                }, 10); // Small delay to allow transition
            } else {
                // Expand the section
                seriesList.style.maxHeight = `${seriesList.scrollHeight}px`; // Set to full height
                seriesList.style.padding = '15px'; // Add padding back
            }

            // Toggle classes
            seriesList.classList.toggle('expanded');
            header.classList.toggle('collapsed');
        }

        // Collapse all sections by default
        document.querySelectorAll('.match-type-header').forEach(header => {
            const seriesList = header.nextElementSibling;
            seriesList.style.maxHeight = '0';
            seriesList.style.padding = '0';
            header.classList.add('collapsed');
        });
    </script>
@endsection
