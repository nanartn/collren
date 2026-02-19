<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center">
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          {{ __('Collren.') }}
        </h2>
        <p>Pilih salah satu kostum terbaik mu!</p>
      </div>
      {{-- <div class="ml-auto">
        <a href="#"
          class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Kostum
          Hilang</a>
      </div> --}}
    </div>
  </x-slot>

  <div class="bg-gray mt-5">
    <div class="space-y-12">
      <div class="border-b mx-5 px-3 border-gray-900/10 pb-12">
        <h1 class="text-bold font-semibold leading-7 text-gray-900">Add Costume</h1>
        <form method="post" action="{{ route ('admin.addCostume') }}" enctype="multipart/form-data">
          @csrf
          <div class="mt-10 grid grid-cols-1 gap-x-7 gap-y-8 sm:grid-cols-6">
            <div class="sm:col-span-6">
              <label for="namaKostum" class="block text-sm font-medium leading-6 text-gray-900">Nama Costume</label>
              <div class="mt-2">
                <input id="namaKostum" name="namaKostum" type="text" autocomplete="namaKostum"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
              </div>
            </div>
            <fieldset>
              <legend class="text-sm font-semibold leading-4 text-gray-900">Size</legend>
              <div class="mt-6 space-y-6">
                <div class="relative flex gap-x-3">
                  <div class="flex h-6 items-center">
                    <input type="checkbox" name="size[]" value="XL"
                      class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                  </div>
                  <div class="flex-shrink-0 h-6">
                    <label for="size[]" class="font-medium text-gray-900">XL</label>
                  </div>
                </div>
                <div class="relative flex gap-x-4">
                  <div class="flex h-6 items-center">
                    <input type="checkbox" name="size[]" value="L"
                      class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                  </div>
                  <div class="flex-shrink-0 h-6">
                    <label for="size[]" class=" font-medium text-gray-900">L</label>
                  </div>
                </div>
                <div class="relative flex gap-x-3">
                  <div class="flex h-6 items-center">
                    <input type="checkbox" name="size[]" value="M"
                      class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                  </div>
                  <div class="flex-shrink-0 h-6">
                    <label for="size[]" class="font-medium text-gray-900">M</label>
                  </div>
                </div>
              </div>
            </fieldset>

            <div class="col-span-full">
              <label for="deskripsi" class="block text-sm font-medium leading-6 text-gray-900">Deskripsi
                Kostum</label>
              <div class="mt-2">
                <textarea id="deskripsi" name="deskripsi" rows="3"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"></textarea>
              </div>
              <p class="mt-3 text-sm leading-6 text-gray-600">*Berikan deskripsi kostum</p>
            </div>

            <div class="sm:col-span-2">
              <label for="hargaKostum" class="block text-sm font-medium leading-6 text-gray-900">Harga Costume (Rp,-)
              </label>
              <div class="mt-2">
                <input id="hargaKostum" name="hargaKostum" type="text" autocomplete="hargaKostum"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
              </div>
            </div>

            <div class="sm:col-span-2">
              <label for="stokAwal" class="block text-sm font-medium leading-6 text-gray-900">Stok Awal </label>
              <div class="mt-2">
                <input id="stokAwal" name="stokAwal" type="text" autocomplete="stokAwal"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
              </div>
            </div>

            <div class="sm:col-span-2">
              <label for="stokAkhir" class="block text-sm font-medium leading-6 text-gray-900">Stok Akhir </label>
              <div class="mt-2">
                <input id="stokAkhir" name="stokAkhir" type="text" autocomplete="stokAkhir"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
              </div>
            </div>

            <div class="col-span-full mt-2">
              <div class="mb-0">
                <label for="foto" class="form-label">Upload Costume</label>
                <input
                  class="form-control bg-indigo-600 bg-white rounded-md border-0 py-1.5 text-black shadow-sm ring-1 ring-inset ring-white placeholder:text-white focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                  type="file" id="foto" name="foto" @error('foto') is-invalid @enderror>
              </div>
            </div>

          </div>
          <div class="border-b border-gray-900/10 pb-12"></div>
          <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="button" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button>
            <button type="submit"
              class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>