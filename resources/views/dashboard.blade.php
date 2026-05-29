<x-layouts.app>
    <div class="flex h-full w-full flex-1 flex-col gap-4 p-4">

        <!-- stats row -->
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-blue-900 bg-slate-900 p-4">
                <p class="text-sm text-blue-400">Account Number</p>
                <p class="text-2xl font-bold text-white tracking-widest">{{ auth()->user()->account_number }}</p>
            </div>

            <div class="rounded-xl border border-blue-900 bg-slate-900 p-4">
                <p class="text-sm text-blue-400">Balance</p>
                <p class="text-2xl font-bold text-white">{{ "₦" . number_format((auth()->user()->wallet->balance/100), 2)  }}</p>
            </div>

            <div class="rounded-xl border border-blue-900 bg-slate-900 p-4">
                <p class="text-sm text-blue-400">Total Transactions</p>
                <p class="text-2xl font-bold text-white">0</p>
            </div>
        </div>

        <!-- transactions area -->
        <div class="relative h-full flex-1 rounded-xl border border-blue-900 bg-slate-900 p-4">
            <div class="flex justify-around items-center p-3">
                <div class="flex flex-col items-center gap-4">
                    <!-- trigger button -->
                    <flux:modal.trigger name="transfer-modal" class="bg-blue-600 flex flex-col items-center gap-4 rounded-md p-3 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="lucide lucide-send-icon lucide-send">
                            <path
                                d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/>
                            <path d="m21.854 2.147-10.94 10.939"/>
                        </svg>

                    </flux:modal.trigger>
                    <flex:button class="text-sm font-bold">
                Send Money
                </flex:button>
                </div>
                <div class="flex flex-col items-center gap-4">
                    <button class="bg-blue-600 flex flex-col items-center gap-4 rounded-md p-3 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone-call-icon lucide-phone-call"><path d="M13 2a9 9 0 0 1 9 9"/><path d="M13 6a5 5 0 0 1 5 5"/><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/></svg>

                    </button>
                    <span class="text-sm font-bold">
                Airtime/Data
                </span>
                </div>
                <div class="flex flex-col items-center gap-4">
                    <button class="bg-blue-600 flex flex-col items-center gap-4 rounded-md p-3 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-volleyball-icon lucide-volleyball"><path d="M11 7a16 16 20 0 1 10.98 4.362"/><path d="M12 12a13 13 0 0 1-8.66 5"/><path d="M16.83 13.634a16 16 0 0 1-9.267 7.328"/><path d="M20.66 17A13 13 0 0 0 12 12a13 13 0 0 1 0-10"/><path d="M8.17 15.366a16 16 0 0 1-1.713-11.69"/><circle cx="12" cy="12" r="10"/></svg>

                    </button>
                    <span class="text-sm font-bold">
                Betting
                </span>
                </div>
                <div class="flex flex-col items-center gap-4">
                    <button class="bg-blue-600 flex flex-col items-center gap-4 rounded-md p-3 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-monitor-play-icon lucide-monitor-play"><path d="M15.033 9.44a.647.647 0 0 1 0 1.12l-4.065 2.352a.645.645 0 0 1-.968-.56V7.648a.645.645 0 0 1 .967-.56z"/><path d="M12 17v4"/><path d="M8 21h8"/><rect x="2" y="3" width="20" height="14" rx="2"/></svg>

                    </button>
                    <span class="text-sm font-bold">
                TV
                </span>
                </div>
                <div class="flex flex-col items-center gap-4">
                    <button class="bg-blue-600 flex flex-col items-center gap-4 rounded-md p-3 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-hand-coins-icon lucide-hand-coins"><path d="M11 15h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 17"/><path d="m7 21 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9"/><path d="m2 16 6 6"/><circle cx="16" cy="9" r="2.9"/><circle cx="6" cy="5" r="3"/></svg>

                    </button>
                    <span class="text-sm font-bold">
                Loan
                </span>
                </div>
                <div class="flex flex-col items-center gap-4">
                    <button class="bg-blue-600 flex flex-col items-center gap-4 rounded-md p-3 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-graduation-cap-icon lucide-graduation-cap"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>

                    </button>
                    <flex:button class="text-sm font-bold">
                Education
                </flex:button>
                </div>
            </div>
            <flux:modal name="transfer-modal" class="border border-blue-900 bg-slate-900">
                <div class="flex flex-col gap-4 p-4 bg-slate-900">
                    <flux:heading>Transfer Funds</flux:heading>

                    <flux:input wire:model="amount" label="Amount" type="number" placeholder="Enter amount" />
                    <flux:input wire:model.blur="recipient" label="Recipient Account" type="text" placeholder="Account number" />

                    @if($recipientName)

                    <flux:input wire:model="recipientName" value="{{$recipientName}}" disabled label="Recipient Name" type="text" placeholder="THIS WILL AUTOMATICALLY FILL IN THE ACCOUNT NAME" />

                    @endif


                    <flux:button wire:click="transfer" variant="primary">Send</flux:button>
                </div>
            </flux:modal>
        <hr class="my-2">
        </div>

    </div>
</x-layouts.app>
