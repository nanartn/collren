<x-app-layout>


  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div id="menu">
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
          <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
              <tr>
                <th scope="col" class="px-6 py-3">
                  ID Pelanggan
                </th>
                <th scope="col" class="px-6 py-3">
                  ID Kostum
                </th>
                <th scope="col" class="px-6 py-3">
                  Nama Peminjam
                </th>
                <th scope="col" class="px-6 py-3">
                  Status
                </th>
                <th scope="col" class="px-6 py-3">
                  Action
                </th>
              </tr>
            </thead>
            <tbody>
              @foreach ($dikembalikan as $data)
              <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                <th scope="row" class="px-5 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                  {{ $data->id }}
                </th>
                <td class="px-6 py-4">
                  {{ $data->id_kostum }}
                </td>
                <td class="px-6 py-4">
                  {{ $data->namaPeminjam }}
                </td>
                <td class="px-6 py-4">
                  {{ $data->status }}
                </td>
                <td class="px-4 py-4 ">
                  <a href="{{ route('admin.bukti', $data->id    ) }}"
                    class="fs-6 text-blue-600 dark:text-blue-500 hover:underline font-medium"><i
                      class="bi bi-envelope-paper h5 mx-1"></i>Show</a>
                  <form method="POST" action="{{route('admin.deleteData',['id' => $data->id ]) }}">
                    @csrf
                    <button type="submit" class="fs-6 text-red-600 dark:text-red-500 hover:underline mt-1"><i
                        class="bi bi-trash-fill h5"></i> Delete</button>
                  </form>
                </td>

                {{-- <td class="px-6 py-4">

                </td> --}}
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</x-app-layout>