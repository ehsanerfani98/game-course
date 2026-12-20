@extends('layouts.panel')

@section('title', 'لاگ دانلودها')
@section('panel_title', 'لاگ دانلودها')

@section('content')
    <div class="card overflow-hidden">
        @if($logs->isEmpty())
            <div class="p-8 text-center text-sm text-slate-400">دانلودی ثبت نشده است.</div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">کاربر</th>
                            <th class="table-th">فایل</th>
                            <th class="table-th">دوره</th>
                            <th class="table-th">IP</th>
                            <th class="table-th">تاریخ و ساعت</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr class="table-row-hover">
                                <td class="table-td">
                                    <a href="{{ route('admin.users.show', $log->user) }}" class="text-sm font-semibold text-primary-600 hover:underline dark:text-primary-300">{{ $log->user->displayName() }}</a>
                                </td>
                                <td class="table-td text-xs">{{ $log->file->title }}</td>
                                <td class="table-td text-xs text-slate-500">{{ $log->course->title }}</td>
                                <td class="table-td text-xs" dir="ltr">{{ $log->ip }}</td>
                                <td class="table-td text-xs">{{ fa_datetime($log->created_at) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 pb-5">
                @include('partials.pager', ['paginator' => $logs])
            </div>
        @endif
    </div>
@endsection
