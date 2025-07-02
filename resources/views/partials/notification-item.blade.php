@foreach ($notifications as $notification)
    @php
        $message = $notification->data['message'];
    @endphp

    <div
        class="w-100 list-group-item d-flex justify-content-between align-items-center @if ($notification->read_at) read-notification @endif">
        <div class="w-75">
            <div class="fw-bold">
                @switch($notification->data['type'])
                    @case('user_deposit')
                        <span>
                            {{ $message }}
                            <b>{{ formatAmount($notification->data['amount']) }} </b>
                            <a href="{{ route('admin.transactions.index') }}">
                                View
                            </a>
                        </span>
                    @break

                    @default
                        <span>{{ $message }}</span>
                @endswitch
            </div>
            <small
                class="text-muted">{{ \Carbon\Carbon::parse($notification->created_at)->format('d M Y, h:i A') }}</small>
        </div>

        @empty($notification->read_at)
            <a href="#" class="text-decoration-none text-primary text-right mark-as-read w-25"
                data-id="{{ $notification->id }}">
                Mark as Read
            </a>
        @endempty
    </div>
@endforeach
