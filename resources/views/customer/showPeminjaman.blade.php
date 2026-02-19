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
      <form class="mx-5 px-4 space-y-12" action="{{ route('customer.showPeminjam') }}">
        @csrf
        <div class="flex min-h-full items-stretch justify-center text-center md:items-center md:px-2 lg:px-4">
          {{-- <div
            class="flex w-full transform text-left text-base transition md:my-8 md:max-w-2xl md:px-4 lg:max-w-4xl">
            <div
              class="relative flex w-full items-center overflow-hidden bg-white px-4 pb-8 pt-14 shadow-2xl sm:px-6 sm:pt-8 md:p-6 lg:p-8">
              <div class="grid w-full grid-cols-1 items-start gap-x-6 gap-y-8 sm:grid-cols-12 lg:gap-x-8">
                <div class="aspect-h-3 aspect-w-2 overflow-hidden rounded-lg bg-gray-100 sm:col-span-4 lg:col-span-5">
                  <img src="{{ asset('storage/'. $data->foto) }}" alt="Foto Kostum" class="object-cover object-center">
                </div>

                <div class="sm:col-span-8 lg:col-span-7">
                  <h1 class="text-3xl font-bold text-gray-900 sm:pr-12">{{ $data->namaKostum }}</h1>

                  <section aria-labelledby="information-heading" class="mt-2">
                    <h3 id="information-heading" class="sr-only">{{ $data->hargaKostum }}</h3>
                    <p class="text-2xl text-gray-900">{{ $data->deskripsi }}</p>
                  </section>

                  <section aria-labelledby="options-heading" class="mt-10">
                    <h3 id="options-heading" class="sr-only"> @foreach ($data->size as $size)
                      {{ $size }} ,
                      @endforeach</h3>

                  </section>
                </div>
              </div>
            </div>
          </div> --}}
        </div>
        <div class="border-b border-gray-900/10 pb-12">
          <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

            {{-- tampilan sesuai id --}}
            <div class="sm:col-span-3">
              <label for="namaPeminjam" class="block text-sm font-medium leading-6 text-gray-900">Nama Lengkap</label>
              <div class="mt-2">
                <input type="text" name="namaPeminjam" id="namaPeminjam" autocomplete="given-name"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                {{ $detailPinjam->namaPeminjam }}
              </div>
            </div>

            <div class="sm:col-span-3">
              <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email address</label>
              <div class="mt-2">
                <input id="email" name="email" type="email" autocomplete="email"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                {{ $detailPinjam->email }}
              </div>
            </div>

            <div class="sm:col-span-3">
              <label for="text" class="block text-sm font-medium leading-6 text-gray-900">No. Tlp</label>
              <div class="mt-2">
                <input id="tlp" name="tlp" type="text" autocomplete="tlp"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                {{ $detailPinjam->tlp }}
              </div>
            </div>


            <div class="sm:col-span-3">
              <label for="size" class="block text-sm font-medium leading-6 text-gray-900">Size Kostum</label>
              <div class="mt-2">
                <select id="size" name="size" autocomplete="size"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                  {{ $detailPinjam-> }}
                </select>
              </div>
            </div>

            <div class="col-span-full">
              <label for="alamat" class="block text-sm font-medium leading-6 text-gray-900">Alamat</label>
              <div class="mt-2">
                <textarea id="alamat" name="alamat" rows="3"
                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ $detailPinjam->alamat }}</textarea>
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
                type="file" id="struk" name="struk" @error('struk') is-invalid @enderror>{{ $detailPinjam->struk }}
            </div>
          </div>
        </div>
        <div class="border-b border-gray-900/10 pb-12">
          <div class="mt-3 flex items-center justify-end gap-x-6">
            <button type="button" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button>
            <button type="submit"
              class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
          </div>
        </div>

    </div>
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