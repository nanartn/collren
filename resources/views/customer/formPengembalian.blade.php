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

  <div class="bg-gray mt-5">
    <div class="space-y-12 mx-5">
      <form action="{{ route('customer.pengembalian') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="border-b border-gray-900/10 pb-12">
          <h2 class="text-base font-semibold leading-7 text-gray-900">Denda Pembayaran</h2>
          <p class="mt-1 text-sm leading-6 text-gray-600">*penjelasan singkat (alamat pengiriman , denda, contact)</p>
          <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

            <div class="sm:col-span-3">
              <label for="namaPeminjam" class="block text-sm font-medium leading-6 text-gray-900">Nama Lengkap</label>
              <div class="mt-2">
                <input type="text" name="namaPeminjam" id="namaPeminjam" autocomplete="given-name"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
              </div>
            </div>

            <div class="sm:col-span-3">
              <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email</label>
              <div class="mt-2">
                <input id="email" name="email" type="email" autocomplete="email"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
              </div>
            </div>

            <div class="sm:col-span-2">
              <label for="id_kostum" class="block text-sm font-medium leading-6 text-gray-900">Jenis Kostum</label>
              <div class="mt-2">
                <select id="id_kostum" name="id_kostum" autocomplete="id_kostum"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                  <option disabled selected>Jenis Kostum</option>
                  @foreach($pinjam as $data)
                  <option value="{{$data->id_kostum}}">{{ $data->namaKostum }} - {{
                    $data->email
                    }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="sm:col-span-2">
              <label for="status_kostum" class="block text-sm font-medium leading-6 text-gray-900">Status Kostum</label>
              <div class="mt-2">
                <select id="status_kostum" name="status_kostum" autocomplete="status_kostum"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                  <option disabled selected>Status Kostum</option>
                  <option>Lengkap</option>
                  <option>Cacat/Sobek</option>
                  <option>Aksesoris Hilang</option>
                </select>
              </div>
            </div>

            <div class="sm:col-span-2">
              <label for="jenis_pengiriman" class="block text-sm font-medium leading-6 text-gray-900">Jasa
                Pengiriman</label>
              <div class="mt-2">
                <select id="jenis_pengiriman" name="jenis_pengiriman" autocomplete="jenis_pengiriman"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                  <option disabled selected>Jasa Pengiriman</option>
                  <option>GoSend</option>
                  <option>JNE</option>
                </select>
              </div>
            </div>

            <div class="col-span-full mt-5">
              <div class="mb-0">
                <label for="bukti_kostum" class="form-label">Bukti Kelengkapan Kostum</label>
                <input
                  class="form-control bg-indigo-600 bg-white rounded-md border-0 py-1.5 text-black shadow-sm ring-1 ring-inset ring-white placeholder:text-white focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                  type="file" id="bukti_kostum" name="bukti_kostum" @error('bukti_kostum') is-invalid @enderror>
              </div>
            </div>


          </div>
          <h2 class="text-base font-semibold leading-7 text-gray-900 mt-5">Terima Kasih ! >.< </h2>
        </div>
        <div class="border-b border-gray-900/10 pb-12">
          <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="button" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button>
            <button type="submit"
              class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
          </div>
        </div>
      </form>
    </div>
  </div>

</x-app-layout>