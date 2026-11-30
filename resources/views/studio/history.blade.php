@extends('layouts.app')

@section('title', 'Draping History - Kesaria Textile Company Admin Panel')

@section('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<style>
    /* Full-width flush container override for History DataTable */
    .container {
        padding: 14px 16px !important;
        max-width: 100% !important;
    }

    .history-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .history-table-card {
        width: 100%;
        padding: 18px;
        overflow: hidden;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .admin-table {
        width: 100% !important;
        border-collapse: collapse !important;
        text-align: left;
    }

    .admin-table thead th {
        background: #f8fafc !important;
        color: var(--text-muted) !important;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 13px 16px !important;
        border-bottom: 1px solid var(--border-glass) !important;
        white-space: nowrap;
    }

    .admin-table tbody tr {
        border-bottom: 1px solid var(--border-glass);
        transition: background 0.15s ease;
    }

    .admin-table tbody tr:hover {
        background: #fcfcfd !important;
    }

    .admin-table td {
        padding: 12px 16px !important;
        font-size: 13.5px;
        color: var(--text-primary);
        vertical-align: middle;
        border-bottom: 1px solid var(--border-glass) !important;
    }

    /* DataTables Controls Custom White Theme */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 14px;
        font-size: 13px;
        color: var(--text-secondary);
        font-weight: 600;
    }

    .dataTables_wrapper .dataTables_length select {
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid var(--border-glass);
        background: #f8fafc;
        color: var(--text-primary);
        outline: none;
        margin: 0 6px;
        font-family: inherit;
    }

    .dataTables_wrapper .dataTables_filter input {
        padding: 7px 14px;
        border-radius: 9px;
        border: 1px solid var(--border-glass);
        background: #f8fafc;
        color: var(--text-primary);
        outline: none;
        margin-left: 8px;
        font-family: inherit;
        min-width: 220px;
    }

    .dataTables_wrapper .dataTables_filter input:focus,
    .dataTables_wrapper .dataTables_length select:focus {
        border-color: var(--gold-primary);
        background: #ffffff;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 14px !important;
        font-size: 13px;
        color: var(--text-secondary) !important;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: 12px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 8px !important;
        border: 1px solid var(--border-glass) !important;
        background: #ffffff !important;
        color: var(--text-primary) !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        padding: 5px 12px !important;
        margin-left: 4px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: var(--gold-gradient) !important;
        color: #ffffff !important;
        border-color: transparent !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #fff5f5 !important;
        color: var(--gold-primary) !important;
        border-color: var(--gold-primary) !important;
    }

    table.dataTable.no-footer {
        border-bottom: 1px solid var(--border-glass) !important;
    }

    .garment-thumb {
        width: 46px;
        height: 58px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid var(--border-glass);
        background: #f8fafc;
        display: block;
    }

    .angle-mini-thumbs {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .angle-mini-img {
        width: 38px;
        height: 50px;
        border-radius: 6px;
        object-fit: contain;
        border: 1px solid var(--border-glass);
        background: #ffffff;
    }

    .category-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: #fff5f5;
        color: var(--gold-primary);
        border: 1px solid rgba(217, 28, 36, 0.22);
        text-transform: capitalize;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-completed {
        background: rgba(16, 185, 129, 0.12);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }

    .status-failed {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .status-processing {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    .action-btns {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 700;
        background: var(--gold-gradient);
        color: #ffffff;
        text-decoration: none;
        box-shadow: 0 3px 10px rgba(217, 28, 36, 0.22);
        transition: all 0.2s ease;
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 15px rgba(217, 28, 36, 0.32);
    }

    .btn-zip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid var(--border-glass);
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-zip:hover {
        background: #f1f5f9;
        color: var(--text-primary);
        border-color: #cbd5e1;
    }
</style>
@endsection

@section('content')
<div class="history-header">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: var(--text-primary);">Draping History</h1>
    </div>

    <a href="{{ route('studio.create') }}" class="btn btn-gold">
        <i class="fa-solid fa-plus"></i> New Draping Job
    </a>
</div>

<div class="glass-panel history-table-card">
    <div class="table-responsive">
        <table id="draping-history-table" class="admin-table display">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Original Garment</th>
                    <th>Title / SKU</th>
                    <th>Category</th>
                    <th>4-Angle Renders</th>
                    <th>Status</th>
                    <th>Compute Time</th>
                    <th>Created Date</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobs as $index => $job)
                <tr>
                    <td style="font-weight: 700; color: var(--text-muted);">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        @if($job->garment)
                            <img src="{{ $job->garment->thumbnail_url }}" alt="Garment" class="garment-thumb">
                        @endif
                    </td>

                    <td>
                        <div style="font-weight: 700; color: var(--text-primary);">
                            {{ $job->garment->title ?? 'Garment Drape' }}
                        </div>
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 2px;">
                            {{ $job->garment->formatted_size ?? '' }}
                        </div>
                    </td>

                    <td>
                        <span class="category-badge">
                            {{ $job->garment->category ?? 'saree' }}
                        </span>
                    </td>

                    <td>
                        <div class="angle-mini-thumbs">
                            @foreach($job->angles->take(4) as $angle)
                                <img src="{{ asset('storage/' . $angle->output_image_path) }}"
                                     alt="{{ $angle->angle_key }}"
                                     title="{{ $angle->angle_title }}"
                                     class="angle-mini-img">
                            @endforeach
                            @if($job->angles->count() === 0)
                                <span style="font-size: 12px; color: var(--text-muted);">—</span>
                            @endif
                        </div>
                    </td>

                    <td>
                        @if($job->status === 'completed')
                            <span class="status-badge status-completed">
                                <i class="fa-solid fa-circle-check"></i> Completed
                            </span>
                        @elseif($job->status === 'failed')
                            <span class="status-badge status-failed">
                                <i class="fa-solid fa-circle-xmark"></i> Failed
                            </span>
                        @else
                            <span class="status-badge status-processing">
                                <i class="fa-solid fa-spinner fa-spin"></i> {{ ucfirst(str_replace('_', ' ', $job->status)) }}
                            </span>
                        @endif
                    </td>

                    <td style="font-weight: 600; color: var(--text-secondary);">
                        {{ $job->compute_time_seconds ? $job->compute_time_seconds . 's' : '—' }}
                    </td>

                    <td style="color: var(--text-secondary); font-size: 12.5px; white-space: nowrap;">
                        {{ $job->created_at ? $job->created_at->format('d M Y, h:i A') : '—' }}
                    </td>

                    <td style="text-align: right; white-space: nowrap;">
                        <div class="action-btns">
                            <a href="{{ route('studio.show', $job->id) }}" class="btn-view">
                                <i class="fa-solid fa-eye"></i> View
                            </a>
                            @if($job->angles->count() > 0)
                            <a href="{{ route('studio.downloadZip', $job->id) }}" class="btn-zip" title="Download 4-Angle ZIP">
                                <i class="fa-solid fa-download"></i>
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function () {
        $('#draping-history-table').DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            order: [[0, 'asc']],
            columnDefs: [
                { orderable: false, targets: [1, 4, 8] }
            ],
            language: {
                search: "Search Records:",
                lengthMenu: "Show _MENU_ entries"
            }
        });
    });
</script>
@endsection
