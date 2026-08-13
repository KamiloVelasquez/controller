<div>
    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Matriz de escalamiento</h1>
    <p class="mb-4">Para reportar un servidor que no se encuentre dentro de la matriz por favor envia un correo a
        <a href="mailto:qjguerrero@indracompany.com; lmrios@indracompany.com?subject=Actualización de Matriz&body= %0D%0A Por favor actualizar en la matriz el servidor: %0D%0A %0D%0A SERVIDOR: %0D%0A EVENTO/ALARMA: %0D%0A COMPONENTE: %0D%0A DATASOURSE: ">Reportar Servidor</a>.</p>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Matriz de servicios</h6>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="form-control">Puedes realizar busquedas por servidor, alarma o componente.</label>
                <input type="text" class="form-control bg-light border-0 small" placeholder="Buscar" wire:model="search">
            </div>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTables" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Servidor</th>
                            <th>Evento/Alarma</th>
                            <th>Componente</th>
                            <th>Acción</th>
                            <th>Urgencia</th>
                            <th>Impacto</th>
                            <th>Categoria</th>
                            <th>Grupo Gestion</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->SERVIDOR_BD }}</td>
                                <td>{{ $item->EVENTO }}</td>
                                <td>{{ $item->COMPONENTE }}</td>
                                <td>{{ $item->ACCION_EJECUTAR }}</td>
                                <td>{{ $item->URGENCIA }}</td>
                                <td>{{ $item->IMPACTO }}</td>
                                <td>{{ $item->CATEGORIA_SD }}</td>
                                <td>{{ $item->GRUPO_GESTION_SD }}</td>
                                <td><button class="btn btn-primary" wire:click="showDetails({{ $item->id }})"><i class="fas fa-eye"></i></button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="float-right">
                {{ $data->links() }}
            </div>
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
                    <h5 class="modal-title" id="exampleModalLabel">Información del servicio</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close" wire:click="hideDetailsModal()">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                @if ($selectedItem)
                <div class="modal-body">
                    <h5 class="mb-1 mt-2"><b>ID {{ $selectedItem->id }} </b>| Servidor <b>{{ $selectedItem->SERVIDOR_BD }}</b></h5>
                    <hr class="sidebar-divider">
                    <div class="row">
                        <div class="col-3">
                            <h5 class="font-weight-bold">Herramienta</h5>
                            <p>{{ $selectedItem->HERRAMIENTA }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Servidor</h5>
                            <p>{{ $selectedItem->SERVIDOR_BD }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Ambiente</h5>
                            <p>{{ $selectedItem->AMBIENTE }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Sistema operativo</h5>
                            <p>{{ $selectedItem->SISTEMA_OPERATIVO }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">
                            <h5 class="font-weight-bold">Aplicacion</h5>
                            <p>{{ $selectedItem->APLICACION }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Evento</h5>
                            <p>{{ $selectedItem->EVENTO }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Componente</h5>
                            <p>{{ $selectedItem->COMPONENTE }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Significado</h5>
                            <p>{{ $selectedItem->SIGNIFICADO }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">
                            <h5 class="font-weight-bold">Urgencia</h5>
                            <p>{{ $selectedItem->URGENCIA }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Impacto</h5>
                            <p>{{ $selectedItem->IMPACTO }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Categoria SD</h5>
                            <p>{{ $selectedItem->CATEGORIA_SD }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Grupo SD</h5>
                            <p>{{ $selectedItem->GRUPO_GESTION_SD }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">
                            <h5 class="font-weight-bold">Acción a ejecutar</h5>
                            <p>{{ $selectedItem->ACCION_EJECUTAR }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Correo</h5>
                            <p>{{ $selectedItem->CORREO }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Grupo whatsapp</h5>
                            <p>{{ $selectedItem->GRUPO_WHATSAPP }}</p>
                        </div>
                        <div class="col-3">
                            <h5 class="font-weight-bold">Admon INDRA</h5>
                            <p>{{ $selectedItem->ADMON_INDRA }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">
                            <h5 class="font-weight-bold">Admon TANGO</h5>
                            <p>{{ $selectedItem->ADMON_TANGO }}</p>
                        </div>
                        <div class="col-9">
                            <h5 class="font-weight-bold">Observaciones</h5>
                            <p>{{ $selectedItem->OBSERVACIONES }}</p>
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
