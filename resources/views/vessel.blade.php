@extends('layouts/app')

@section('title', 'Vessels')
@section('content')
<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Vessel List</h6>
        <a href="vessel/form" class="btn btn-primary btn-sm">Add Vessel</a>
    </div>
</div>
<div class="card-body">
        @if (count($vessels) > 0)
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-sm" id="dataTable" style="font-size: 10px;">
                <thead class="thead-light">
                    <tr>
                        <th>Name Of Employer</th>
                        <th>Name of Ship</th>
                        <th>IMO No.</th>
                        <th>Official No.</th>
                        <th>Call Sign</th>
                        <th>Gross Tonnage</th>
                        <th>Kilo Watt</th>
                        <th>Ship Type</th>
                        <th>Ship Flag</th>
                        <th>P & I Policy No.</th>
                        <th>Policy Date of Validity</th>
                        <th>MLC Certificate No.</th>
                        <th>Date of Issue of MLC Certificate</th>
                        <th>Financial Security Document Number</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vessels as $vessel)
                        <tr>
                            <td>{{ strtoupper(str_replace('_', ' ', $vessel->employer ?? 'N/A')) }}</td>
                            <td>{{ strtoupper($vessel->ship_name ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->imo_number ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->official_number ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->call_sign ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->gross_tonnage ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->kilo_watt ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->ship_type ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->ship_flag ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->policy_number ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->policy_validity ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->mlc_certificate_number ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->mlc_issue_date ?? 'N/A') }}</td>
                            <td>{{ strtoupper($vessel->financial_security_document_number ?? 'N/A') }}</td>
                            <td>
                                <a href="{{ route('vessel.edit', $vessel->id) }}">
                                    Edit
                                </a>
                                <a
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#vesselModal"
                                    data-sea="{{ $vessel->sea_document }}"
                                    data-cba="{{ $vessel->cba_document }}"
                                    data-policy="{{ $vessel->policy_document }}"
                                    data-financial="{{ $vessel->financial_security_document }}"
                                    data-dmlc1="{{ $vessel->dmlc_part_1 }}"
                                    data-dmlc2="{{ $vessel->dmlc_part_2 }}"
                                >
                                    Documents
                                </a>
                                @if(auth()->user()->role == "admin")
                                    <a href="{{ route('vessel.delete', $vessel->id) }}" class="text-danger">
                                        Delete
                                    </a>
                                @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$vessels->links()}}
        </div>
        @else
            <p>No Result</p>
        @endif
    </div>
    <!-- Modal -->
    <div class="modal fade" id="vesselModal" tabindex="-1" aria-labelledby="vesselModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="vesselModalLabel">Vessel Documents</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <ul class="list-group">
                <li class="list-group-item"><strong>Sea Document:</strong> <span id="modalSeaDocWrapper"></span></li>
                <li class="list-group-item"><strong>CBA Document:</strong> <span id="modalCbaDocWrapper"></span></li>
                <li class="list-group-item"><strong>Policy Document:</strong> <span id="modalPolicyDocWrapper"></span></li>
                <li class="list-group-item"><strong>Financial Security Document:</strong> <span id="modalFinancialDocWrapper"></span></li>
                <li class="list-group-item"><strong>DMLC Part 1:</strong> <span id="modalDmlc1Wrapper"></span></li>
                <li class="list-group-item"><strong>DMLC Part 2:</strong> <span id="modalDmlc2Wrapper"></span></li>
            </ul>
        </div>
        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('vesselModal');

        modal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const basePath = '{{ url('') }}/storage/';

            const setDownloadButton = (wrapperId, file) => {
                const wrapper = document.getElementById(wrapperId);
                if (file) {
                    const fileUrl = basePath + file;
                    wrapper.innerHTML = `
                        <a href="${fileUrl}" class="btn btn-sm btn-outline-success" target="_blank" download>Download</a>
                    `;
                } else {
                    wrapper.textContent = 'N/A';
                }
            };

            setDownloadButton('modalSeaDocWrapper', button.getAttribute('data-sea'));
            setDownloadButton('modalCbaDocWrapper', button.getAttribute('data-cba'));
            setDownloadButton('modalPolicyDocWrapper', button.getAttribute('data-policy'));
            setDownloadButton('modalFinancialDocWrapper', button.getAttribute('data-financial'));
            setDownloadButton('modalDmlc1Wrapper', button.getAttribute('data-dmlc1'));
            setDownloadButton('modalDmlc2Wrapper', button.getAttribute('data-dmlc2'));
        });
    });
    </script>

@endsection