<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transaction') }}
        </h2>
        <a  class="px-4 py-2 bg-black text-white rounded-lg " href="{{route('transaction.create')}}">Create</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <table class="w-full">
                <thead class="bg-gray-50 p-6 rounded-xl shadow">
                    <tr class="border-b">
                        <td class="px-6 py-3 text-center">#</td>
                        <td class="px-6 py-3 text-center">Title</td>
                        <td class="px-6 py-3 text-center">Type</td>
                        <td class="px-6 py-3 text-center">Amount</td>
                        <td class="px-6 py-3 text-center">Balance before</td>
                        <td class="px-6 py-3 text-center">Balance after</td>
                        <td class="px-6 py-3 text-center">User name</td>
                        <td class="px-6 py-3 text-center">Created at</td>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @foreach ($transactions as $transaction)
                        
                   
                    <tr class="border-b">
                        <td class="px-6 py-3 text-center">{{$transaction->id}}</td>
                        <td class="px-6 py-3 text-center">{{$transaction->title}}</td>
                        <td class="px-6 py-3 text-center">{{$transaction->type}}</td>
                        <td class="px-6 py-3 text-center">{{$transaction->amount}}</td>
                        <td class="px-6 py-3 text-center">{{$transaction->balance_before}}</td>
                        <td class="px-6 py-3 text-center">{{$transaction->balance_after}}</td>
                        <td class="px-6 py-3 text-center">{{$transaction->users->name}}</td>
                        <td class="px-6 py-3 text-center">{{$transaction->created_at}}</td>
                    </tr>
                     @endforeach
                </tbody>

            </table>
        </div>
    </div>
</x-app-layout>