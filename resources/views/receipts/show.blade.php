<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none; } }
        body { background-color: #f3f4f6; padding: 20px; }
    </style>
</head>
<body>
    <button onclick="window.print()" class="no-print mb-4 bg-blue-600 text-white px-4 py-2 rounded">Print Receipt</button>

    <div class="max-w-4xl mx-auto p-8 bg-white  rounded-[2rem] shadow-lg font-serif relative">
        <img src="/head.png" alt="">
        
        <div class="border-2 border-blue-800 rounded-[2rem] p-8 pt-12 mt-4 relative">
            <div  class="absolute -top-5 left-1/2 -translate-x-1/2 bg-red-700 text-white px-8 py-1 rounded-full text-xl italic font-bold">Receipt</div>
           
           
            <div class="flex w-full mb-8 italic text-blue-900">
            <div class="flex-1">

                 <div class="mt-2 text-lg">
            Date: <span class="border-b border-blue-800 w-40 inline-block text-center">{{ $receipt->receipt_date }}</span>
        </div>
              </div>
         <div class="flex-[2] flex flex-col items-end">
        <div>No: {{ str_pad($receipt->id, 5, '0', STR_PAD_LEFT) }}</div>
       
    </div>
</div>
            <div class="space-y-8">
                <div class="flex border-b border-blue-800"><span class="text-blue-900 italic text-lg">Received from:</span><span class="ml-4 font-bold">{{ $receipt->received_from }}</span></div>
                <div class="flex border-b border-blue-800"><span class="text-blue-900 italic text-lg">The sum of:</span><span class="ml-4 font-bold text-sm uppercase">{{ $receipt->sum_in_words }}</span></div>
                <div class="flex border-b border-blue-800"><span class="text-blue-900 italic text-lg">Being payment for:</span><span class="ml-4 font-bold">{{ $receipt->payment_for }}</span></div>
            </div>

            <div class="mt-12 flex justify-between items-center">
                <div class="border-2 border-blue-800 rounded-full px-6 py-2 text-2xl font-bold text-blue-900">
                    ₦ {{ number_format($receipt->amount_naira) }} : {{ $receipt->amount_kobo ?? '00' }} K
                </div>
                <div class="text-right">
                    <div class="border-b border-blue-800 w-48 mb-1"> Management: Signed</div>
                    <p class="text-[10px] text-blue-900 font-bold italic">Authorized Signature</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>