<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://id.allfont.net/allfont.css?fonts=bookman-old-style" rel="stylesheet" type="text/css" />
    <title>{{ $title }}</title>
    <style type="text/css">
        @page {
            margin: 100px 25px;
        }

        body {
            font-family: 'Bookman Old Style', sans-serif;
            font-size: 12px;
        }
        .page-break {
            page-break-after: always;
        }

        header {
            position: fixed;
            top: -70px;
            left: 0px;
            right: 0px;
            height: 50px;

            /** Extra personal styles **/
            background-color: #eda012;
            color: white;
            font-size: 16px;
            text-align: center;
            line-height: 35px;
        }

        footer {
            position: fixed; 
            bottom: -60px; 
            left: 0px; 
            right: 0px;
            height: 50px; 

            /** Extra personal styles **/
            background-color: #f1f2f3;
            text-align: center;
            line-height: 35px;
        }

        .text-center {
            text-align: center
        }

        .text-justify {
            text-align: justify;
        }
        table {
            border-collapse: collapse;
        }
        table tr th {
            border: 1px solid black;
            padding: 2px;
        }
        table tr td {
            border: 1px solid black;
            padding: 2px;
        }
    </style>
</head>
<body>
    @include('partials.print.header')
    @include('partials.print.footer')
    <main>
        <p>{{ $title }}</p>
        <table style="width: 100%">
            <tr>
                <th width="10" align="center">No</th>
                @foreach ($columns as $kol)
                    <th align="center">{{ $kol->label }}</th>
                @endforeach
            </tr>
            @foreach ($items as $item)
                <tr>
                    <td valign="top">{{ $item['no'] }}</td>
                    @foreach($columns as $kol)
                    <td valign="top">{{ $item[$kol->field] }}</td>
                    @endforeach
                </tr>
            @endforeach
        </table>
    </main>
</body>
</html>