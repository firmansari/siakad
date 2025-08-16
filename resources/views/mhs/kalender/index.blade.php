@extends('layouts.default')
@section('title', 'Kalender Akademik')

@section('content')
    <x-title type="student" title="Kalender Akademik" />
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <table class="table table-borderless table-striped table-hover">
                    <tbody>
                        @foreach ($items as $row)
                            <tr>
                                <td class="text-center" style="width: 40px;">
                                    <span class="fw-bold text-nowrap">{{ $row->mulai }}</span>
                                </td>
                                <td>
                                    {{ $row->keterangan }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection