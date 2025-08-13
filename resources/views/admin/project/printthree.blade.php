@extends('layouts.app')

@section('content')
    <nav class="bg-gray-800 hide-print">
        <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
            <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
                <span class="self-center text-2xl font-semibold whitespace-nowrap text-white">MTO</span>
            </a>
        </div>
    </nav>

    <section class="bg-gray-500 bg-blend-multiply"
        style="background-image:url(https://www.rekayasa.com/wp-content/uploads/2021/06/FIP_7973-copy.jpg); background-size:cover; background-position:center; background-repeat:no-repeat;">
        <div class="px-2 mx-auto max-w-screen-xl py-10 hide-padding hide-pt">
            <label class="mb-3 block text-xl font-medium text-white" for="large_size">Choose File Image For The Header</label>
            <form action="{{ route('admin.printthree.store', ['projectId' => $projectId]) }}" method="post" enctype="multipart/form-data">
                @method('POST')
                @csrf
                <input name="img"
                    class="mb-10 block w-full text-lg text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                    id="large_size" type="file" accept="image/*">
                <div class="bg-gray-200 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 md:p-6">
                    <div class="flex mx-auto max-w-screen-xl">
                        <main class="w-full">
                            <div class="mx-auto max-w-8xl px-4 sm:px-2">
                                <di class="grid grid-cols-1 gap-4">
                                    <input type="text" name="table_title1" placeholder="Masukkan Judul Untuk Tabel"
                                        class="rounded-lg w-80 mr-3">
                                    <table
                                        class="w-full text-sm text-left rounded rtl:text-right text-gray-500 dark:text-gray-400">
                                        <thead
                                            class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-200">
                                            <tr>

                                                <th scope="col" class="rounded-s-lg px-6 py-3">
                                                    No.
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-center">
                                                    Code
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-center">
                                                    Description
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-center">
                                                    Type
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-center">
                                                    Unit
                                                </th>
                                                <th scope="col" class="rounded-e-lg px-6 py-3 text-center">
                                                    Qty.
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    Num.
                                                </th>
                                                <td
                                                    class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                    <div class="w-full max-w-sm min-w-[200px]">      
                                                        <div class="relative">
                                                          <select
                                                              class="w-full bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
                                                              <option value=""></option>
                                                              <option value=""></option>
                                                          </select>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td
                                                    class="px-6 py-4 gap-2 font-medium text-gray-900 dark:text-white text-center">
                                                    <div class="w-full max-w-sm min-w-[200px]">      
                                                        <div class="relative">
                                                          <select
                                                              class="w-full bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
                                                              <option value=""></option>
                                                              <option value=""></option>
                                                          </select>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td
                                                    class="px-6 py-4 gap-2 font-medium text-gray-900 dark:text-white text-center">
                                                    <div class="w-full max-w-sm min-w-[200px]">      
                                                        <div class="relative">
                                                          <select
                                                              class="w-full bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
                                                              <option value=""></option>
                                                              <option value="">Foreach</option>
                                                          </select>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td
                                                    class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                    <div class="w-full max-w-sm min-w-[200px]">      
                                                        <div class="relative">
                                                          <select
                                                              class="w-16 bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
                                                              <option value=""></option>
                                                              <option value=""></option>
                                                          </select>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td
                                                    class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                    <input type="number" name="" class="rounded-lg w-16">
                                                </td>
                                            </tr>
                                            @foreach ($specificationBulkMaterial as $index => $item)
                                                <tr
                                                    class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                        {{ $index + 1 }}
                                                    </th>
                                                    <td
                                                        class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                        Code
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 gap-2 font-medium text-gray-900 dark:text-white text-left">
                                                        {{ $item->subSystemDescription->Description_name }}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 gap-2 font-medium text-gray-900 dark:text-white text-left">
                                                        {{ $item->material_type }}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                        {{ $item->unit }}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                        {{ $item->total_material }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </main>
                    </div>
                </div>
                <div class="mx-auto max-w-screen-xl py-12 hide-padding hide-pt">
                    <div
                        class="bg-gray-200 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 md:p-6">
                        <div class="flex mx-auto max-w-screen-xl">
                            <main class="w-full">
                                <div class="mx-auto max-w-8xl px-4 sm:px-2">
                                    <div class="grid grid-cols-1 gap-4">
                                        <input type="text" name="table_title2" placeholder="Masukkan Judul Untuk Tabel"
                                            class="rounded-lg w-80 mr-3">
                                        {{-- <button type="submit" class="bg-green-500 hover:bg-green-700 rounded-lg py-2 px-3 font-bold text-white">Submit</button> --}}
                                        <table
                                            class="w-full text-sm text-left rounded rtl:text-right text-gray-500 dark:text-gray-400">
                                            <thead
                                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-200">
                                                <tr>

                                                    <th scope="col" class="rounded-s-lg px-6 py-3 text-center">
                                                        No.
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-center">
                                                        Specification
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-center">
                                                        Size
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-center">
                                                        Unit
                                                    </th>
                                                    <th scope="col" class="rounded-e-lg px-6 py-3 text-center">
                                                        Qty.
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th scope="col" class="px-6 py-3 text-lg text-center">
                                                        <input type="text" name="" placeholder="A."
                                                            class="w-10 rounded-lg">
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-center">
                                                        <input type="text" name="specification"
                                                            placeholder="Masukkan Sub Judul Untuk Tabel"
                                                            class="rounded-lg w-full mr-3 font-normal">
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-center items-center">
                                                    </th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                        Num.
                                                    </th>
                                                    <td
                                                        class="px-6 py-4 gap-2 font-medium text-gray-900 w-1/2 dark:text-white text-center">
                                                        <div class="w-full">      
                                                            <div class="relative">
                                                              <select
                                                                  class="w-full bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
                                                                  <option value=""></option>
                                                                  <option value=""></option>
                                                              </select>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 gap-2 font-medium text-gray-900 w-1/2 dark:text-white text-center">
                                                        <div class="w-full">      
                                                            <div class="relative">
                                                              <select
                                                                  class="w-full bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
                                                                  <option value=""></option>
                                                                  <option value=""></option>
                                                              </select>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                        <div class="w-full max-w-sm min-w-[200px]">      
                                                            <div class="relative">
                                                              <select
                                                                  class="w-16 bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
                                                                  <option value=""></option>
                                                                  <option value=""></option>
                                                              </select>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                        <input type="number" name="" class="rounded-lg w-16">
                                                    </td> 
                                                </tr>
                                            </tr>
                                                @foreach ($specification as $index => $item)
                                                <tr
                                                    class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                                    <th scope="row"
                                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                            {{ $index + 1 }}
                                                        </th>
                                                        <td
                                                            class="px-6 py-4 gap-2 font-medium text-gray-900 w-1/2 dark:text-white text-left">
                                                            {{ $item->specification }}
                                                        </td>
                                                        <td
                                                            class="px-6 py-4 gap-2 font-medium text-gray-900 w-1/2 dark:text-white text-left">
                                                            Size
                                                        </td>
                                                        <td
                                                            class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                            {{ $item->unit }}
                                                        </td>
                                                        <td
                                                            class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                            {{ $item->qty }}
                                                        </td> 
                                                    </tr>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </main>
                        </div>
                    </div>
                    <div class="px-2 mx-auto max-w-screen-xl py-10 hide-padding hide-pt">
                        <div
                            class="bg-gray-200 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 md:p-6">
                            <div class="flex mx-auto max-w-screen-xl">
                                <main class="w-full">
                                    <div class="mx-auto max-w-8xl px-4 sm:px-2">
                                        <div class="grid grid-cols-1 gap-4">
                                            <input type="text" name="table_title3"
                                                placeholder="Masukkan Judul Untuk Tabel" class="rounded-lg w-80 mr-3">
                                            <table
                                                class="w-full text-sm text-left rounded rtl:text-right text-gray-500 dark:text-gray-400">
                                                <thead
                                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-200">
                                                    <tr>
                                                        <th scope="col" class="rounded-s-lg px-4 py-3 text-center">
                                                            ITEM NO.
                                                        </th>
                                                        <th scope="col" class="px-4 py-3 text-center">
                                                            ID NO.
                                                        </th>
                                                        <th scope="col" class="w-1/2 px-6 py-3 text-center">
                                                            Description
                                                        </th>
                                                        <th scope="col" class="px-4 py-3 text-center">
                                                            Unit
                                                        </th>
                                                        <th scope="col" class="rounded-e-lg px-4 py-3 text-center">
                                                            Qty.
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th scope="col" class="rounded-s-lg px-4 py-3 text-center">

                                                        </th>
                                                        <th scope="col" class="px-4 py-3 text-center">
                                                        </th>
                                                        <th scope="col" class="w-1/2 px-6 py-3 text-center">
                                                            <input type="text" name="description"
                                                                placeholder="Masukkan Sub Judul Untuk Tabel"
                                                                class="rounded-lg w-full mr-3 font-normal">
                                                        </th>
                                                        <th scope="col" class="px-4 py-3 text-center">

                                                        </th>
                                                        <th scope="col" class="rounded-e-lg px-4 py-3 text-center">
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr
                                                    class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                                        <th scope="row"
                                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                            Num.
                                                        </th>
                                                        <td
                                                            class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                            <div class="w-full max-w-sm min-w-[200px]">      
                                                                <div class="relative">
                                                                  <select
                                                                      class="w-16 bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
                                                                      <option value=""></option>
                                                                      <option value=""></option>
                                                                  </select>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td
                                                            class="px-6 py-4 gap-2 font-medium text-gray-900 w-full whitespace-nowrap dark:text-white text-center">
                                                            <div class="w-full">      
                                                                <div class="relative">
                                                                  <select
                                                                      class="w-full bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
                                                                      <option value=""></option>
                                                                      <option value=""></option>
                                                                  </select>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td
                                                            class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                            <div class="w-full max-w-sm min-w-[200px]">      
                                                                <div class="relative">
                                                                  <select
                                                                      class="w-16 bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
                                                                      <option value=""></option>
                                                                      <option value=""></option>
                                                                  </select>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td
                                                            class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                            <input type="number" name="" class="rounded-lg w-16">
                                                        </td>
                                                </tr>
                                                    @foreach ($specification as $index => $item)
                                                    <tr
                                                        class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                                            <th scope="row"
                                                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                                {{ $index + 1 }}.
                                                            </th>
                                                            <td
                                                                class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                                {{ $item->id_no }}
                                                            </td>
                                                            <td
                                                                class="px-6 py-4 gap-2 font-medium text-gray-900 dark:text-white text-left">
                                                                {{ $item->subSystemDescription->Description_name }}
                                                            </td>
                                                            <td
                                                                class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                                {{ $item->unit }}
                                                            </td>
                                                            <td
                                                                class="px-6 py-4 gap-2 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                                                {{ $item->qty }}
                                                            </td>
                                                    </tr>
                                                        @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </main>
                            </div>
                        </div>
                        {{-- <div class="bg-gray-200 mt-10 p-5 w-full max-h-screen-xl rounded-lg">
                            <label for="footer" class="block mb-2 text-lg font-medium text-gray-900">Fill this out for
                                the
                                footer section</label>
                            <textarea name="footer" id="footer" rows="4"
                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="Write your footer here..."></textarea>
                        </div>  --}}
                        <div class="font-bold flex justify-between mt-5">
                            <p class="text-2xl text-gray-900 invisible">Total Price : Rp. {{ $totalPrice }}</p>
                            <div>
                                <button type="submit"
                                    class="bg-green-500 hover:bg-green-700 rounded-lg py-2 px-4 mr-2 font-bold text-white">Submit</button>
                                <a href="{{ route('printpdf') }}" target="_blank"
                                    class="hide-print text-lg shadow-lg bg-blue-700 text-white py-2 px-3 rounded-lg"><i
                                        class="fa-solid fa-print"></i> Print</a>
                            </div>
                        </div>
            </form>

        </div>
    </section>
@endsection
