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
    <form action="{{ route('customer.pinjam', $detailCostume->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="space-y-12">
        <div class="flex min-h-full items-stretch justify-center text-center md:items-center md:px-2 lg:px-4">
          <div class="flex w-full transform text-left text-base transition md:my-8 md:max-w-2xl md:px-4 lg:max-w-4xl">
            <div
              class="relative flex w-full items-center overflow-hidden bg-white px-4 pb-8 pt-14 shadow-2xl sm:px-6 sm:pt-8 md:p-6 lg:p-8 rounded">
              <div class="grid w-full grid-cols-1 items-start gap-x-6 gap-y-8 sm:grid-cols-12 lg:gap-x-8">
                <div class="aspect-h-3 aspect-w-2 overflow-hidden rounded-lg bg-gray-100 sm:col-span-4 lg:col-span-5">
                  <img src="{{ asset('storage/'. $detailCostume->foto) }}" alt="Foto Kostum"
                    class="aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-md bg-gray-200 lg:aspect-none group-hover:opacity-75 lg:h-80">
                </div>

                <div class="sm:col-span-8 lg:col-span-7 mt-5">
                  <h1 class="text-3xl font-bold text-gray-900 sm:pr-12">{{ $detailCostume->namaKostum }}</h1>

                  <h2 class="text-2xl text-gray-900 sm:pr-12 mt-3">Rp. {{ $detailCostume->hargaKostum }}</h2>
                  <p class="mt-3 text-1xl text-gray-900">Deskripsi Kostum</p>
                  <p class="">{{ $detailCostume->deskripsi }}</p>

                  <section aria-labelledby="options-heading" class="mt-3">
                    <h3 id="options-heading" class=""> Size : @foreach ($detailCostume->size as $size)
                      {{ $size }} ,
                      @endforeach</h3>
                  </section>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="space-y-12">
        <div class="border-b border-gray-900/10 pb-12">
          <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

            <div class="sm:col-span-3">
              <label for="namaPeminjam" class="block text-sm font-medium leading-6 text-gray-900">Nama Lengkap</label>
              <div class="mt-2">
                <input type="text" name="namaPeminjam" id="namaPeminjam" autocomplete="given-name"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
              </div>
            </div>

            <div class="sm:col-span-3">
              <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email address</label>
              <div class="mt-2">
                <input id="email" name="email" type="email" autocomplete="email"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
              </div>
            </div>

            <div class="sm:col-span-3">
              <label for="text" class="block text-sm font-medium leading-6 text-gray-900">No. Tlp</label>
              <div class="mt-2">
                <input id="tlp" name="tlp" type="text" autocomplete="tlp"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
              </div>
            </div>


            <div class="sm:col-span-3">
              <label for="size" class="block text-sm font-medium leading-6 text-gray-900">Size Kostum</label>
              <div class="mt-2">
                <select id="size" name="size" autocomplete="size"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                  <option disabled selected>Size Kostum</option>
                  @foreach ($detailCostume->size as $size)
                  <option value="{{ $size }}">{{ $size }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-span-full">
              <label for="alamat" class="block text-sm font-medium leading-6 text-gray-900">Alamat</label>
              <div class="mt-2">
                <textarea id="alamat" name="alamat" rows="3"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"></textarea>
              </div>
              <p class="mt-3 text-sm leading-6 text-gray-600">*Pastikan alamat dan nama penerima sesuai</p>
            </div>
          </div>

          <h2 class="text-base font-semibold leading-7 text-gray-900 mt-5">Transaksi Pembayaran</h2>
          <p class="mt-1 text-sm leading-6 text-gray-600">*Silahkan lakukan transaksi pembayaran</p>
          <div class="mx-5 px-5 mt-5 grid grid-cols-2">
            <div class="align-items-center mx-5 px-5">
              <div class=" w-95 overflow-hidden rounded-md lg:aspect-none group-hover:opacity-75 ">
                <img src="{{ asset ('bca.png') }}" alt="bca"
                  class="h-full w-full object-cover object-center lg:h-full lg:w-full">
              </div>
              <div class="mt-4 flex justify-center flex-col items-center">
                <p class="qr-num mt-3 mb-0 ">913913981</p>
                <p class="qr-name">a.n Ratna Syifa</p>
                {{-- <button
                  class="mt-2 rounded-md bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                  onclick="salinNomorRekening()">Copy</button> --}}
              </div>
            </div>
            <div class="align-items-center mx-5 px-5">
              <div class=" w-95 overflow-hidden rounded-md lg:aspect-none group-hover:opacity-75 ">
                <img src="{{ asset ('dana.png') }}" alt="dana"
                  class="h-full w-full object-cover object-center lg:h-full lg:w-full">
              </div>
              <div class="mt-4 flex justify-center flex-col items-center">
                <p class="qr-num mt-4 mb-0 ">01281181</p>
                <p class="qr-name" style="font-size: 1rem;">a.n Ratna Syifa</p>
                {{-- <button
                  class="mt-2 rounded-md bg-indigo-600 px-5 mx-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                  onclick="salinNomorRekening()">Copy</button> --}}
              </div>
            </div>
          </div>

          <div class="col-span-full mt-5">
            <div class="mb-0">
              <label for="struk" class="form-label">Upload Bukti Transfer</label>
              <input
                class="form-control bg-indigo-600 bg-white rounded-md border-0 py-1.5 text-black shadow-sm ring-1 ring-inset ring-white placeholder:text-white focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                type="file" id="struk" name="struk" @error('struk') is-invalid @enderror>
            </div>
          </div>
          <h2 class="text-base font-semibold leading-7 text-gray-900 mt-5">Noted. Lama pengiriman untuk kota JABODETABEK
            ±
            7 hari setelah pengisian formulir </h2>
        </div>

        <div class="border-b border-gray-900/10 pb-12">
          <div class="mt-3 flex items-center justify-end gap-x-6">
            <button type="button" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button>
            <button type="submit"
              class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
          </div>
        </div>

    </form>
  </div>

  <script>
    function salinNomorRekening() {
        var teksRekening = document.querySelector('.qr-num').textContent;

        var textarea = document.createElement('textarea');
        textarea.value = teksRekening;

        document.body.appendChild(textarea);

        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        alert('Nomor Telah Disalin !');
        
        
    }
  </script>
</x-app-layout>