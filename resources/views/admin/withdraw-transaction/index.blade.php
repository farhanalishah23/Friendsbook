@extends('admin.layouts.master')

@section('title', 'Manage Withdraw Transaction')

@section('content')
    <div class="container-fluid">
        @include('admin.common.alerts')
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Withdraw Transaction</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->user->name }}</td>
                                    <td><span class="badge badge-info">{{ ucfirst($item->type) ?? 'N/A' }}</span></td>
                                    <td>${{ $item->amount }}</td>
                                    <td>
                                        @php
                                            $badgeClass = 'badge-secondary';
                                            if ($item->status === 'approved') $badgeClass = 'badge-success';
                                            elseif ($item->status === 'rejected') $badgeClass = 'badge-danger';
                                            elseif ($item->status === 'pending') $badgeClass = 'badge-warning';
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ ucfirst($item->status) ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @if($item->status === 'approved')
                                            -
                                        @else
                                            <div class="dropdown">
                                                <button class="btn btn-link text-dark p-0 m-0" type="button"
                                                    id="dropdownMenu{{ $item->id }}" data-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false">
                                                    <i class="fas fa-cog fa-lg"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-right"
                                                    aria-labelledby="dropdownMenu{{ $item->id }}">
                                                    <li>
                                                        <a href="javascript:void(0);"
                                                            class="dropdown-item text-success modal-btn"
                                                            data-toggle="modal"
                                                            data-target="#updateStatusModal"
                                                            data-id="{{ $item->id }}"
                                                            data-action="{{ route('admin.transaction.update-withdraw-status', $item->id) }}">
                                                            <i class="fas fa-edit"></i>
                                                            Update Status
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="POST" id="updateStatusForm" action="">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="updateStatusModalLabel">Update Status</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control" required>
            <option value="" disabled selected>Select Status</option>
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
    // Button click par modal show karo
    $('.modal-btn').click(function(){

        var action = $(this).data('action');
        $('#updateStatusForm').attr('action', action);

    });
</script>
@endpush
