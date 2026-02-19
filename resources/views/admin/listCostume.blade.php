<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center">
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          {{ __('Collren.') }}
        </h2>
        <p>Pilih salah satu kostum terbaik mu!</p>
      </div>
      <div class="ml-auto">
        <a href="{{ route ('admin.viewAddCostume') }}"
          class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Add
          Costume
        </a>
      </div>
    </div>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div id="menu">
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
          <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
              <tr>
                <th scope="col" class="px-6 py-2 text-center">
                  ID Kostum
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                  Nama Kostum
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                  Size
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                  Deskripsi
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                  Harga
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                  Stok Awal
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                  Stok Akhir
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                  Action
                </th>
              </tr>
            </thead>
            @foreach ($viewKostum as $data)
            <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
              <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                {{ $data->id }}
              </th>
              <td class="px-6 py-4 text-center">
                {{ $data->namaKostum }}
              </td>
              <td class="px-6 py-4 text-center">
                @foreach ($data->size as $size)
                | {{ $size }} |
                @endforeach
              </td>
              <td class="px-6 py-4 ">
                {{ $data->deskripsi }}
              </td>
              <td class="px-6 py-4 text-center">
                {{ $data->hargaKostum }}
              </td>
              <td class="px-6 py-4 text-center text-center">
                {{ $data->stokAwal }}
              </td>
              <td class="px-6 py-4 text-center text-center">
                {{ $data->stokAkhir }}
              </td>
              <td class="px-6 py-4 text-center">
                <a href="{{ route('admin.viewItem', $data->id    ) }}"
                  class="fs-6 text-blue-600 dark:text-blue-500 hover:underline"><i class="bi bi-pencil-square h5"></i>
                  Update</a>
                <form method="POST" action="{{route('admin.delete',['id' => $data->id ]) }}">
                  @csrf
                  <button type="submit" class="fs-6 text-red-600 dark:text-red-500 hover:underline mt-1"><i
                      class="bi bi-trash-fill h5"></i> Delete</button>
                </form>
              </td>
            </tr>
            @endforeach
          </table>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>