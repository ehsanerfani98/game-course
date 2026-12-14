@extends('layouts.panel')

@section('title', 'کاربران')
@section('panel_title', 'کاربران')

@section('content')
    <div class="card mb-6 p-4">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="q" value="{{ $q }}" class="input-base max-w-sm" placeholder="جستجو با نام یا شماره موبایل...">
            <button type="submit" class="btn-ghost">جستجو</button>
        </form>
    </div>

    <div class="card overflow-hidden">
        @if($users->isEmpty())
            <div class="p-8 text-center text-sm text-slate-400">کاربری یافت نشد.</div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">کاربر</th>
                            <th class="table-th">موبایل</th>
                            <th class="table-th">نقش</th>
                            <th class="table-th">مجوزها</th>
                            <th class="table-th">عضویت</th>
                            <th class="table-th"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr class="table-row-hover">
                                <td class="table-td">
                                    <div class="font-semibold">{{ $user->displayName() }}</div>
                                    @if($user->email)<div class="mt-0.5 text-xs text-slate-400" dir="ltr">{{ $user->email }}</div>@endif
                                </td>
                                <td class="table-td text-sm" dir="ltr">{{ pretty_mobile($user->mobile) }}</td>
                                <td class="table-td">
                                    @if($user->isAdmin())
                                        @include('components.badge', ['color' => 'violet', 'slot' => 'مدیر'])
                                    @else
                                        @include('components.badge', ['color' => 'slate', 'slot' => 'کاربر'])
                                    @endif
                                </td>
                                <td class="table-td text-sm">{{ fa($user->permissions_count) }}</td>
                                <td class="table-td text-xs">{{ fa_date($user->created_at) }}</td>
                                <td class="table-td">
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn-ghost !px-3 !py-1.5 text-xs">مشاهده و صدور مجوز</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 pb-5">
                @include('partials.pager', ['paginator' => $users])
            </div>
        @endif
    </div>
@endsection
