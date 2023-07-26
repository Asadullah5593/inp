  
<div class="ticker-container">
    <div class="row-custom">
        <div class="breakng-news">
            <div class="play-bn pp-ticker hide">
                <img src="{{asset('images/play-black.png')}}" height="20" width="20">
            </div>
            <div class="pause-bn pp-ticker">
                <img src="{{asset('images/pause-black.png')}}" height="20" width="20">
            </div>
        </div>
        <div class="marquee">
            <div class="marquee__item">
              
                @foreach($breakingNewss as $rows)
                <div>
                    <a href="#">{{$rows->title}}</a>
                    <span class="marquee__seperator dot-sep"></span>
                </div>
                @endforeach
                
            </div>
        </div>
    </div>
</div>