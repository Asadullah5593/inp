@extends('site.layouts.app')

@push('style')
    <link rel="stylesheet" href="{{ asset('css/stylefinal.css') }}">
    <style>
        .rate-card {
            position: relative;
            width: 150px;
            height: 150px;
            background-color: #f1f1f1;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .badge-currency {
            position: absolute;
            top: 8px;
            right: 8px;
            background-color: #ff5a5a;
            color: white;
            padding: 4px 8px;
            font-weight: bold;
            border-radius: 8px;
            font-size: 12px;
            text-transform: uppercase;
        }

        .flag-image {
            width: 55px;
            height: 55px;
            margin-bottom: 10px;
        }

        .rate-details {
            display: flex;
            flex-direction: column;
        }

        .currency-name {
            font-size: 14px;
            color: #333;
            font-weight: bold;
            margin: 0;
        }

        .currency-value {
            font-size: 18px;
            color: #000;
            font-weight: bold;
            margin: 5px 0 0;
        }

        .rate-content {
            display: flex;
            align-items: center;
        }

        .rate-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .header-text {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #9e1b21;
            margin-bottom: 15px;
        }

        .description-text {
            font-size: 16px;
            line-height: 1.6;
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        .list-items {
            margin: 15px 0;
            padding-left: 20px;
        }

        .list-items li {
            list-style-type: circle;
            font-size: 14px;
            color: #333;
            margin-bottom: 8px;
        }
    </style>
@endpush

@section('content')
    <div class="container my-5">
        <!-- Header Section -->
        {{-- {{ dd($userInfo->currencyRates) }} --}}
        <h1 class="header-text">PKR to USD, AED, SAR</h1>
        <p class="description-text">Currency rates in Pakistan today,</p>
        <p class="description-text">
            The value of the Pakistani Rupee (PKR) is determined by the State Bank of Pakistan, which allows its value to
            fluctuate based on supply and demand in the foreign exchange market. This means that the rupee’s exchange rate
            is influenced by a variety of factors, including economic indicators such as inflation, interest rates, and
            trade balances, political stability, and exchange rates with other countries.
        </p>
        <p class="description-text">
            Pakistanis also search for the United States dollar (USD), United Arab Emirates dirham (AED), and Saudi Arabian
            riyal (SAR) rates for a variety of reasons, including:
        </p>
        <ul class="list-items">
            <li>To compare exchange rates for international money transfers</li>
            <li>To stay up to date with the latest exchange rates</li>
            <li>To convert currencies for international travel</li>
            <li>To track exchange rate fluctuations over time</li>
            <li>To compare exchange rates for different currencies</li>
        </ul>

        <h2 class="header-text">Exchange Rates</h2>
        <div class="rate-container">
            <!-- USD Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[11]['code'] }}</span>
                <img src="{{ asset('images/us-flag.png') }}" alt="US Flag" class="flag-image">
                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[11]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[11]['value'] }} /-</h2>
                </div>
            </div>

            <!-- SAR Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[10]['code'] }}</span>
                <img src="{{ asset('images/sa-flag.png') }}" alt="US Flag" class="flag-image">
                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[10]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[10]['value'] }} /-</h2>
                </div>
            </div>

            <!-- AED Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[0]['code'] }}</span>
                <img src="{{ asset('images/ae-flag.png') }}" alt="US Flag" class="flag-image">
                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[0]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[0]['value'] }} /-</h2>
                </div>
            </div>

            <!-- AUD Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[1]['code'] }}</span>
                <img src="{{ asset('images/au-flag.png') }}" alt="US Flag" class="flag-image">
                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[1]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[1]['value'] }} /-</h2>
                </div>
            </div>

            <!-- GBP Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[5]['code'] }}</span>
                <img src="{{ asset('images/uk-flag.png') }}" alt="US Flag" class="flag-image">
                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[5]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[5]['value'] }} /-</h2>
                </div>
            </div>

            <!-- CAD Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[3]['code'] }}</span>
                <img src="{{ asset('images/ca-flag.png') }}" alt="US Flag" class="flag-image">
                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[3]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[3]['value'] }} /-</h2>
                </div>
            </div>
        </div>

        <div class="rate-container mt-4">
            <!-- JPY Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[7]['code'] }}</span>
                <img src="{{ asset('images/jp-flag.png') }}" alt="US Flag" class="flag-image">
                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[7]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[7]['value'] }} /-</h2>
                </div>
            </div>

            <!-- CNY Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[4]['code'] }}</span>
                <img src="{{ asset('images/cn-flag.png') }}" alt="US Flag" class="flag-image">
                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[4]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[4]['value'] }} /-</h2>
                </div>
            </div>

            <!-- BHD Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[2]['code'] }}</span>
                <img src="{{ asset('images/bh-flag.png') }}" alt="US Flag" class="flag-image">
                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[2]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[2]['value'] }} /-</h2>
                </div>
            </div>

            <!-- KWD Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[8]['code'] }}</span>
                <img src="{{ asset('images/kw-flag.png') }}" alt="US Flag" class="flag-image">
                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[8]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[8]['value'] }} /-</h2>
                </div>
            </div>

            <!-- QAR Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[9]['code'] }}</span>
                                <img src="{{ asset('images/qa-flag.png') }}" alt="US Flag" class="flag-image">

                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[9]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[9]['value'] }} /-</h2>
                </div>
            </div>

            <!-- INR Rate Card -->
            <div class="rate-card">
                <span class="badge-currency">{{ $userInfo->currencyRates[6]['code'] }}</span>
                <img src="{{ asset('images/in-flag.png') }}" alt="US Flag" class="flag-image">
                <div class="rate-details">
                    <p class="currency-name">{{ $userInfo->currencyRates[6]['name'] }}</p>
                    <h2 class="currency-value">PKR {{ $userInfo->currencyRates[6]['value'] }} /-</h2>
                </div>
            </div>
        </div>
        <div class="text-center mt-5 font-weight-bold">
            <p>Note: The currency rates displayed here are indicative only and are subject to change</p>
        </div>
    </div>
@endsection
