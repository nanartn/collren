<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center">
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          {{ __('Collren.') }}
        </h2>
        <p>Pilih salah satu kostum terbaik mu!</p>
      </div>
    </div>
  </x-slot>

  <div class="bg-gray mx-5">
    <div class="space-y-12">
      <div class="border-b border-gray-900/10 pb-12">
        <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

          <div class="sm:col-span-3">
            <label for="namaPeminjam" class="block text-sm font-medium leading-6 text-gray-900">Nama Lengkap</label>
            <div class="mt-2">
              <input type="text" value="{{ $data->namaPeminjam }}" id="namaPeminjam" autocomplete="given-name" disabled
                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>
          </div>

          <div class="sm:col-span-3">
            <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email address</label>
            <div class="mt-2">
              <input id="email" value="{{ $data->email }}" disabled type="email" autocomplete="email"
                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>
          </div>

          <div class="sm:col-span-3">
            <label for="text" class="block text-sm font-medium leading-6 text-gray-900">No. Tlp</label>
            <div class="mt-2">
              <input id="tlp" value="{{ $data->email }}" disabled type="text" autocomplete="tlp"
                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>
          </div>

          <div class="sm:col-span-3">
            <label for="text" class="block text-sm font-medium leading-6 text-gray-900">ID | Nama Kostum | Size</label>
            <div class="mt-2">
              <input id="tlp" value="{{ $costumes->id }} | {{ $costumes->namaKostum }} | {{ $data->size }}" disabled
                type="text" autocomplete="tlp"
                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>
          </div>


          <div class="col-span-full">
            <label for="alamat" class="block text-sm font-medium leading-6 text-gray-900">Alamat</label>
            <div class="mt-2">
              <textarea id="alamat" value="{{ $data->alamat }}" disabled rows="3"
                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ $data->alamat }}</textarea>
            </div>
          </div>


          <div
            class="aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-md bg-gray-200 lg:aspect-none group-hover:opacity-75 lg:h-80">
            <img src="{{ asset('storage/'. $data->struk) }}" alt="Gambar Kostum"
              class="h-full w-full object-cover object-center lg:h-full lg:w-full">
          </div>
        </div>
      </div>

    </div>


</x-app-layout>