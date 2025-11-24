@extends('site.layouts.app')

@push('style')
    <link rel="stylesheet" href="{{ asset('css/stylefinal.css') }}">
    <style>
        .rate-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            height: 100%;
        }

        .badge-gold {
            background-color: #ff5a5a;
            color: white;
            padding: 5px 10px;
            /* font-size: 14px; */
            font-weight: bold;
            border-radius: 8px;
            text-align: center;
            width: auto;
            margin: 0 auto;
        }

        .rate-card h2 {
            font-size: 20px;
            margin: 10px 0;
        }

        .rate-card img {
            width: 150px;
            margin: 10px 0;
        }

        .rate-card p {
            color: rgb(156, 149, 149);
            align-self: flex-end;
            margin-top: auto;
            font-weight: bold;
        }
    </style>
@endpush

@section('content')
{{-- {{ dd($userInfo) }} --}}
    <div class="container my-5 gold-section">
        <!-- Header Section -->
        <h1 class="text-danger text-center mb-3" style="font-size: 28px;">Gold Rates</h1>
        <h3 class="text-center mb-3" style="font-size: 20px;">Today in Pakistan</h3>
        <p class="text-center" style="font-size: 16px; font-weight: bold; line-height:2rem;">Gold rates in Pakistan are determined by the global gold price and the Pakistani rupee
            exchange rate. The price of gold fluctuates depending on the market, and the Pakistani rupee exchange rate also
            fluctuates, so the gold rate in Pakistan sometimes changes frequently. The rates are updated every few hours and
            are updated more frequently at times of strong price moves based on live spot gold price.
        </p>

        <div class="row g-3 mt-4">
            <div class="col-md-3 col-sm-6">
                <div class="rate-card">
                    <span class="badge-gold">Per Tola</span>
                    <img src="{{ asset('images/gold_bar.png') }}" alt="Gold Icon">
                    <h2>Rs. {{ $userInfo->goldPricePerTola }}/-</h2>
                    <p>24K Gold</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="rate-card">
                    <span class="badge-gold">Per 10 Gram</span>
                    <img src="{{ asset('images/gold_bar.png') }}" alt="Gold Icon">
                    <h2>Rs. {{ $userInfo->goldPricePer10Grams }}/-</h2>
                    <p>24K Gold</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="rate-card">
                    <span class="badge-gold">Per Gram</span>
                    <img src="{{ asset('images/gold_bar.png') }}" alt="Gold Icon">
                    <h2>Rs. {{ $userInfo->goldPricePerGram }}/-</h2>
                    <p>24K Gold</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="rate-card">
                    <span class="badge-gold">Per Ounce</span>
                    <img src="{{ asset('images/gold_bar.png') }}" alt="Gold Icon">
                    <h2>Rs. {{ $userInfo->goldPricePerStandardOunce }}/-</h2>
                    <p>24K Gold</p>
                </div>
            </div>
        </div>

        <div class="mt-5 text-center">
            <p style="font-size: 16px; font-weight: bold; line-height:2rem;">Gold, the yellow metal, has been a symbol of wealth and prosperity for centuries. Beyond its ornamental
                value, gold has played a significant role as a safe haven asset, providing a refuge for investors during
                times of economic uncertainty, geopolitical tensions, and market volatility. In recent years, gold’s safe
                haven status has been reaffirmed, as investors seek shelter from the storms of global economic and political
                instability.

                Gold’s appeal as a safe haven asset is not limited to institutional investors. Individual investors, seeking
                to protect their wealth from market volatility and economic uncertainty, have also turned to gold. The rise
                of online trading platforms and gold exchange-traded funds (ETFs) has made it easier for individuals to
                invest in gold, further boosting demand.

            </p>
        </div>
    </div>
@endsection
