<table>
    <thead>
        <tr>
            <th width="10" align="center">No</th>
            @foreach ($columns as $kol)
                <th align="center">{{ $kol->label }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($items as $item)
        <tr>
            <td valign="top">{{ $item['no'] }}</td>
            @foreach($columns as $kol)
            <td valign="top">{{ $item[$kol->field] }}</td>
            @endforeach
        </tr>
    @endforeach
    </tbody>
</table>