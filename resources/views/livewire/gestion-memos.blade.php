<div>
    <h2 class="text-2xl font-bold mb-4">{{ $modoEdicion ? 'Editar Memo' : 'Registrar Nuevo Memo' }}</h2>

    {{-- Formulario de Creación/Edición --}}
    <form wire:submit.prevent="saveMemo" class="mb-6 p-4 border rounded shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="numero_documento" class="block text-sm font-medium text-gray-700">Número de Memo</label>
                <input type="text" id="numero_documento" wire:model.blur="numero_documento" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                @error('numero_documento') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="fecha_emision" class="block text-sm font-medium text-gray-700">Fecha de Emisión</label>
                <input type="date" id="fecha_emision" wire:model="fecha_emision" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                @error('fecha_emision') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="mt-4">
            <label for="asunto" class="block text-sm font-medium text-gray-700">Asunto</label>
            <input type="text" id="asunto" wire:model="asunto" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            @error('asunto') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="mt-4">
            <label for="contenido_editable_memo" class="block text-sm font-medium text-gray-700">Contenido Adicional (Opcional)</label>
            <textarea id="contenido_editable_memo" wire:model="contenido_editable_memo" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
            @error('contenido_editable_memo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
                <label for="firmante" class="block text-sm font-medium text-gray-700">Firmante</label>
                <input type="text" id="firmante" wire:model="firmante" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>
            <div>
                <label for="destinatario" class="block text-sm font-medium text-gray-700">Destinatario</label>
                <input type="text" id="destinatario" wire:model="destinatario" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ $memoId ? 'Actualizar Memo' : 'Crear Memo' }}
            </button>
            @if($memoId)
                <button type="button" wire:click="resetForm" class="ml-3 inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Cancelar Edición
                </button>
            @endif
        </div>
    </form>

    {{-- Tabla de Listado y Búsqueda --}}
    <div class="mb-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar memos por asunto o número..." class="mt-1 block w-full md:w-1/3 rounded-md border-gray-300 shadow-sm">
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Número</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asunto</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($memos as $memo)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $memo->numero_documento }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $memo->fecha_emision->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $memo->asunto }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button wire:click="edit({{ $memo->id }})" class="text-indigo-600 hover:text-indigo-900 mr-2">Editar</button>
                            <button wire:click="downloadPdf({{ $memo->id }})" class="text-green-600 hover:text-green-900 mr-2">Generar PDF</button>
                            <button wire:click="deleteMemo({{ $memo->id }})" class="text-red-600 hover:text-red-900">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">No se encontraron memos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $memos->links() }}
    </div>

    @script
    <script>
        $wire.on('show-add-register', () => {
            alert('Memo creado con éxito!');
        });
        $wire.on('show-update-register', () => {
            alert('Memo actualizado con éxito!');
        });
        $wire.on('show-delete-register', () => {
            alert('Memo eliminado con éxito!');
        });
    </script>
    @endscript
</div>
