@extends('layouts.master')

@section('title', 'Create Post')

@section('content')
    <main id="site__main" class="2xl:ml-[--w-side]  xl:ml-[--w-side-sm] p-2.5 h-[calc(100vh-var(--m-top))] mt-[--m-top]">

        <!-- timeline -->
        @include('common.alerts')
        <div class="mx-auto max-w-[680px]">
            <!-- Create Post -->
            <div class="text-center py-4 border-b mb-0 dark:border-slate-700">
                <h2 class="text-sm font-medium text-black"> Deposit & Withdraw Money </h2>
            </div>
             <a href="{{ route('wallet.deposit') }}">
                <div class="card border border-primary">
                    <div class="card-body text-primary text-center">Deposit</div>
                </div>
            </a>
            <br>
            <a href="{{ route('wallet.withdraw') }}">
                <div class="card border border-primary">
                    <div class="card-body text-primary text-center">Withdraw</div>
                </div>
            </a>

        </div>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/posts.js') }}"></script>
@endpush
