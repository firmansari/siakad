<table style="width: 100%;">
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