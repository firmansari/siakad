@extends('layouts.akademik')

@section('title', 'Test')

@section('content')
    
@endsection

@section('js')
    <script>
        jQuery(function() {

            loadInboundSearch();
        });
        function loadInboundSearch() {
            var settings = {
                "url": "https://api-flight.travellergram.com/api/v1/partial_offer_requests",
                "method": "POST",
                "timeout": 0,
                "headers": {
                    "Content-Type": "application/json"
                },
                "data": JSON.stringify({
                    "slices": [
                    {
                        "origin": "LHR",
                        "destination": "DXB",
                        "departure_date": "2023-12-15"
                    }
                    ],
                    "passengers": [
                    {
                        "type": "adult"
                    }
                    ],
                    "cabin_class": "economy"
                }),
                };

                $.ajax(settings).done(function (response) {
                    console.log(response);
                });
        }
    </script>
@endsection