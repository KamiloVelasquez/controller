<div>
    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Tiendas</h1>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Horario de servicios</h6>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="form-control">Puedes realizar busquedas por Tienda o Ciudad.</label>
                <input type="text" class="form-control bg-light border-0 small" placeholder="Buscar" wire:model="search">
            </div>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTables" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>DEPARTAMENTO</th>
                            <th>CIUDAD</th>
                            <th>TIENDA</th>
                            <th>SUCURSAL</th>
                            <th>DIRECCION</th>
                            <th>HORARIO</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tiendata as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                {{-- <td>{{ $item->REGIONAL }}</td> --}}
                                <td>{{ $item->DEPARTAMENTO }}</td>
                                <td>{{ $item->CIUDAD }}</td>
                                <td>{{ $item->TIENDA }}</td>
                                <td>{{ $item->SUCURSAL }}</td>
                                <td>{{ $item->DIRECCION }}</td>
                                <td>{{ $item->HORARIO }}</td>
                                <td><button class="btn btn-primary" wire:click="showDetails({{ $item->id }})"><i class="fas fa-eye"></i></button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- <div class="float-right">
                {{ $tiendata->links() }}
            </div> --}}
        </div>
    </div>

    @if($selectedItem)
        <script>
            $('#infoModal').modal('show');
        </script>
    @elseif($selectedItem = null)
        <script>
            $('#infoModal').modal('hide');
        </script>
    @endif

    <!-- info modal -->
    <div class="modal fade" id="infoModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Información de la tienda</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close" wire:click="hideDetailsModal()">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                @if ($selectedItem)
                <div class="modal-body">
                    <h5 class="mb-1 mt-2"><b>ID {{ $selectedItem->id }} </b>| TIENDA <b>{{ $selectedItem->TIENDA }}</b></h5>
                    <hr class="sidebar-divider">
                    <div class="row">
                        <div class="col-3">
                            <h5 class="font-weight-bold">REGIONAL</h5>
                            <p>{{ $selectedItem->REGIONAL }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">C.C.</h5>
                            <p>{{ $selectedItem->CC }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">ADMINISTRADOR</h5>
                            <p>{{ $selectedItem->ADMINISTRADOR }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">MOVIL</h5>
                            <p>{{ $selectedItem->MOVIL }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">
                            <h5 class="font-weight-bold">CORREO</h5>
                            <p>{{ $selectedItem->CORREO }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">COORDINADOR OPERATIVO</h5>
                            <p>{{ $selectedItem->COORDINADOR_OPERATIVO }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">MOVIL COORDINADOR</h5>
                            <p>{{ $selectedItem->MOVIL_COORDINADOR }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">
                            <h5 class="font-weight-bold">CORREO COORDINADOR</h5>
                            <p>{{ $selectedItem->CORREO_COORDINADOR }}</p>
                        </div>
                    </div>
                </div>
                @endif
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" wire:click="hideDetailsModal()" data-dismiss="modal">Salir</button>
                </div>
            </div>
        </div>
    </div>

</div>
