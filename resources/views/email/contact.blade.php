@component('mail::message')
# New Contact Submission

You received a new contact form submission from {{settingHelper('application_name')}}.

<table border="1" style="border-collapse: collapse;width: 100%;margin-bottom: 20px;">
    <tbody>
        <tr><th style="padding: 4px;">Name</th><td style="padding: 4px;">{{ $data['name']}}</td></tr>
        <tr><th style="padding: 4px;">Email</th><td style="padding: 4px;">{{$data['email']}}</td></tr>
        <tr><th style="padding: 4px;">Phone#</th><td style="padding: 4px;">{{ $data['contact'] }}</td></tr>
        <tr><th style="padding: 4px;">Message</th><td style="padding: 4px;">{{ $data['message'] }}</td></tr>
    </tbody>
</table>

{{ config('app.name') }}
@endcomponent
