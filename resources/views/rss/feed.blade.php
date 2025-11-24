<?=
'<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL
?>

<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
		<atom:link href="https://inp.net.pk/inp/rss" rel="self" type="application/rss+xml" />
        <title><![CDATA[ Independent News Pakistan ]]></title>
        <link><![CDATA[ https://inp.net.pk/inp/rss ]]></link>
        <description><![CDATA[{{env('APP_NAME')}}]]></description>
        <language>en</language>
        <pubDate>{{ date(DATE_RFC822) }}</pubDate>
  
        @foreach($posts as $rows)
            <item>
                <title><![CDATA[{{ $rows->post->title }}]]></title>
                <link><![CDATA[ https://inp.net.pk/inp/rss ]]></link>
                <description><![CDATA[{!! $rows->post->content !!}]]></description>
                <category>{{$rows->category->category_name}}</category>
                <author><![CDATA[inpisb.pk@gmail.com]]></author>
                <guid isPermaLink="false">{{env('APP_URL')}}/news-detail/{{$rows->category->slug}}/{{$rows->post->slug}}</guid>
			@if(isset($rows->post->image))
            	<enclosure url="{{asset($rows->post->image->og_image)}}" length="0" type="image/jpg"/>
            @endif
                <pubDate>{{ $rows->post->created_at->toRssString() }}</pubDate>
            </item>
        @endforeach
    </channel>
</rss>