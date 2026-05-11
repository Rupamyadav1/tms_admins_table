<x-app-layout>
    <h2 class="text-center font-semibold mb-6 mt-2">Create Transaction </h2>
    <div class="flex justify-center">
        <form method="post" action="{{route('transaction.store')}}" class="w-[50%] bg-white p-6 rounded-2xl shadow ">
            @csrf
            <div class="mb-4">
                <label for="title">Title: </label>
                <input type="text" class="form-control w-full border-gray-300 rounded-lg shadow" required name="title" id="title">
            </div>
            <div class="mb-4">
                <label for="description">Description: </label>
                <textarea class="form-control w-full border-gray-300 rounded-lg shadow" required name="description" id="description">
                </textarea>
            </div>
            <div class="mb-4">
                <label for="type">Type: </label>
                <select name="type" id="type" class="form-control w-full border-gray-300 rounded-lg shadow">
                    <option>Select type</option>
                    <option value="credit">Credit</option>
                    <option value="debit">Debit</option>

                </select>
            </div>
            <div class="mb-4">
                <label for="amount">Amount: </label>
                <input type="text" name="amount" id="amount" class="form-control w-full border-gray-300 rounded-lg shadow">
            </div>
            
            <div class="text-left">
                <button class="px-4 py-2 bg-blue-500 text-white rounded-lg">Save transaction</button>
            </div>

        </form>

    </div>
</x-app-layout>