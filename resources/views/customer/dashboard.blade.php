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
        <a href="{{ route ('customer.viewPengembalian') }}"
          class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Pengembalian
          Kostum
        </a>
      </div>
    </div>
  </x-slot>

  <div class="bg-white">
    <div class="mx-auto max-w-2xl px-4 py-3 sm:px-6 sm:py-20 lg:max-w-7xl lg:px-8">
      <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
        @foreach ($view as $key => $data)
        <div class="group relative">
          <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $key }}">
            <div class=" aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-md bg-gray-200 lg:aspect-none
            group-hover:opacity-75 lg:h-80">
              <img src="{{ asset('storage/'. $data->foto) }}" alt="Gambar Kostum"
                class="h-full w-full object-cover object-center lg:h-full lg:w-full">
            </div>
            <div class="mt-4 flex justify-between">
              <div>
                <h3 class="text-sm text-gray-700">
                  <span aria-hidden="true" class="absolute inset-0"></span>
                  {{ $data->namaKostum }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">Size :
                  @foreach ($data->size as $size)
                  {{ $size }} ,
                  @endforeach
                </p>
              </div>
              <p class="text-sm font-medium text-gray-900">Rp {{ $data->hargaKostum }}</p>
            </div>
          </a>
        </div>
        <div class="modal fade" id="exampleModal{{ $key }}" tabindex="-1" aria-labelledby="exampleModalLabel"
          aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Costume</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="grid w-full grid-cols-1 items-start gap-x-6 gap-y-8 sm:grid-cols-12 lg:gap-x-8">
                  <div class="aspect-h-3 aspect-w-2 overflow-hidden rounded-lg bg-gray-100 sm:col-span-4 lg:col-span-5">
                    <img src="{{ asset('storage/'. $data->foto) }}" alt="Gambar Kostum"
                      class="object-cover object-center" id="detail-foto">
                  </div>
                  <div class="sm:col-span-8 lg:col-span-7">
                    <h2 class="text-2xl font-bold text-gray-900 sm:pr-12" id="detail-namaKostum">{{ $data->namaKostum }}
                    </h2>
                    <section aria-labelledby="information-heading" class="mt-2">
                      <p class="text-2xl text-gray-900">Rp{{ $data->hargaKostum }} </p>
                    </section>
                    <section aria-labelledby="information-heading" class="mt-3">
                      <p class="text-md text-gray-900">Deskripsi Kostum</p>
                      <p class="text-sm text-gray-900">{{ $data->deskripsi }}</p>
                    </section>

                    <a href="{{ route('customer.detailCostume', $data->id) }}"
                      class="mt-6 flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Pinjam</a>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>

    {{-- <div id="modal-detail" class="modal hidden relative z-10 rounded-md" role="dialog" aria-modal="true"
      data-costume-id="modal-detail">
      <div class="fixed inset-0 hidden bg-gray-500 bg-opacity-75 transition-opacity md:block rounded-md">
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
          <div class="flex min-h-full items-stretch justify-center text-center md:items-center md:px-2 lg:px-4">
            <div
              class="rounded-md flex w-full transform text-left text-base transition md:my-8 md:max-w-2xl md:px-4 lg:max-w-4xl ">
              <div
                class="relative flex w-full items-center overflow-hidden bg-white px-4 pb-8 pt-14 shadow-2xl sm:px-6 sm:pt-8 md:p-6 lg:p-8">
                <button type="button" id='closeButton'
                  class="absolute lg-hidden right-4 top-4 text-gray-400 hover:text-gray-500 sm:right-6 sm:top-8 md:right-6 md:top-6 lg:right-8 lg:top-8">
                  <span class="sr-only">Close</span>
                  <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>

                <div class="grid w-full grid-cols-1 items-start gap-x-6 gap-y-8 sm:grid-cols-12 lg:gap-x-8">
                  <div class="aspect-h-3 aspect-w-2 overflow-hidden rounded-lg bg-gray-100 sm:col-span-4 lg:col-span-5">
                    <img src="" alt="Gambar Kostum" class="object-cover object-center" id="detail-foto">
                  </div>
                  <div class="sm:col-span-8 lg:col-span-7">
                    <h2 class="text-2xl font-bold text-gray-900 sm:pr-12" id="detail-namaKostum"></h2>
                    <section aria-labelledby="information-heading" class="mt-2">
                      <p class="text-2xl text-gray-900" id="detail-hargaKostum">Rp </p>
                    </section>
                    <section aria-labelledby="information-heading" class="mt-3">
                      <p class="text-md text-gray-900">Deskripsi Kostum</p>
                      <p class="text-sm text-gray-900" id="detail-deskripsi"></p>
                    </section>

                    <a class="mt-6 flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                      id="pinjamButton" onclick="pinjamCostume()">Pinjam</a>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> --}}

    {{-- <script>
      function openModal(id, namaKostum, hargaKostum, deskripsi, foto) {
  // var modal = document.getElementById(data-costume-id);
  var modalId = document.getElementById('modal-detail').getAttribute('data-costume-id');
  var modal = document.getElementById(modalId);
  document.getElementById('detail-foto').src = foto;
  document.getElementById('detail-namaKostum').innerText = namaKostum;
  document.getElementById('detail-hargaKostum').innerText = "Rp " + hargaKostum;
  document.getElementById('detail-deskripsi').innerText = deskripsi;
  
  // Set the data-costume-id attribute on the anchor element that triggers the modal
  var triggerElement = document.querySelector('[data-target="#' + id + '"]');
  triggerElement.setAttribute('data-costume-id', id);

  console.log(modalId);
  modal.style.display = "block";
}


       function pinjamCostume() {
          var modal = document.getElementById('modal-detail');
          var id = modal.getAttribute('data-costume-id');
          alert(id);


          // Redirect ke route dengan menggunakan ID kostum
          
          window.location.href="/dashboard/pinjam/"+id
      }

    </script> --}}
    {{-- <script>
      $(document).ready(function() {
            $('#exampleModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var modal = $(this);
    
                modal.find('.modal-title').text(button.data('nama'));
                modal.find('#detail-namaKostum').text(button.data('nama'));
                modal.find('#detail-foto').attr('src', button.data('foto'));
                modal.find('.text-2xl.text-gray-900').text('Rp' + button.data('harga'));
                modal.find('.text-sm.text-gray-900').text(button.data('desc'));
                
                // Setelah mengatur nilai, jika Anda ingin, Anda dapat menyimpan data ini untuk digunakan saat menekan tombol "Pinjam".
                modal.data('nama', button.data('nama'));
                modal.data('harga', button.data('harga'));
                modal.data('desc', button.data('desc'));
                modal.data('foto', button.data('foto'));
            });
        });
    </script> --}}

    <script>
      document.getElementById('closeButton').addEventListener('click', function() {

        document.getElementById('modal-detail').style.display = 'none';

      });
    </script>



</x-app-layout>