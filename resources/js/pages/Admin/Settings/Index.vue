<template>
    <AdminLayout page-title="Pengaturan">
        <Head title="Pengaturan - Admin" />

        <div>
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Pengaturan</h1>
                <p class="text-gray-600">Kelola pengaturan aplikasi dan integrasi. Setiap kotak disimpan dengan tombolnya sendiri.</p>
            </div>

            <!-- Pengingat perubahan yang belum disimpan -->
            <div
                v-if="unsavedSections.length"
                class="sticky top-16 z-20 mb-6 flex items-start gap-2 rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900 shadow-sm"
                role="status"
            >
                <span class="mt-0.5 inline-block w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                <span>Belum disimpan: <strong>{{ unsavedSections.join(', ') }}</strong>. Tekan tombol simpan di kotak tersebut.</span>
            </div>


            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- WhatsApp Settings -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Pengaturan WhatsApp</h2>
                                <p class="text-sm text-gray-600">Kelola nomor WhatsApp dan nama bisnis</p>
                            </div>
                        </div>

                        <form @submit.prevent="updateWhatsApp" class="space-y-4">
                            <div>
                                <label for="whatsapp_number" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor WhatsApp
                                </label>
                                <input
                                    id="whatsapp_number"
                                    v-model="whatsappForm.number"
                                    type="text"
                                    placeholder="6281234567890"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    :class="{ 'border-red-500': whatsappErrors.number }"
                                />
                                <p v-if="whatsappErrors.number" class="mt-1 text-sm text-red-600">
                                    {{ whatsappErrors.number }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    Masukkan nomor tanpa tanda + atau spasi (contoh: 6281234567890)
                                </p>
                            </div>

                            <div>
                                <label for="business_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Bisnis
                                </label>
                                <input
                                    id="business_name"
                                    v-model="whatsappForm.business_name"
                                    type="text"
                                    placeholder="Daeng Digital Printing"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    :class="{ 'border-red-500': whatsappErrors.business_name }"
                                />
                                <p v-if="whatsappErrors.business_name" class="mt-1 text-sm text-red-600">
                                    {{ whatsappErrors.business_name }}
                                </p>
                            </div>

                            <div class="flex justify-end">
                                <button
                                    type="submit"
                                    :disabled="whatsappSubmitting"
                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <span v-if="whatsappSubmitting">Menyimpan...</span>
                                    <span v-else>Simpan Pengaturan WhatsApp<span v-if="whatsappDirty"> •</span></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- App Settings -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Pengaturan Aplikasi</h2>
                                <p class="text-sm text-gray-600">Kelola nama dan URL aplikasi</p>
                            </div>
                        </div>

                        <form @submit.prevent="updateApp" class="space-y-4">
                            <div>
                                <label for="app_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Aplikasi
                                </label>
                                <input
                                    id="app_name"
                                    v-model="appForm.name"
                                    type="text"
                                    placeholder="Daeng Digital Printing"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    :class="{ 'border-red-500': appErrors.name }"
                                />
                                <p v-if="appErrors.name" class="mt-1 text-sm text-red-600">
                                    {{ appErrors.name }}
                                </p>
                            </div>

                            <div>
                                <label for="app_url" class="block text-sm font-medium text-gray-700 mb-2">
                                    URL Aplikasi
                                </label>
                                <input
                                    id="app_url"
                                    v-model="appForm.url"
                                    type="url"
                                    placeholder="https://toko.test"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    :class="{ 'border-red-500': appErrors.url }"
                                />
                                <p v-if="appErrors.url" class="mt-1 text-sm text-red-600">
                                    {{ appErrors.url }}
                                </p>
                            </div>

                            <div class="flex justify-end">
                                <button
                                    type="submit"
                                    :disabled="appSubmitting"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <span v-if="appSubmitting">Menyimpan...</span>
                                    <span v-else>Simpan Pengaturan Aplikasi<span v-if="appDirty"> •</span></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- RajaOngkir Settings -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Pengaturan RajaOngkir</h2>
                                <p class="text-sm text-gray-600">Konfigurasi API ongkir dan pengiriman</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="font-medium text-gray-900">Status RajaOngkir</h3>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full" 
                                          :class="rajaOngkirStatus.enabled ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'">
                                        {{ rajaOngkirStatus.enabled ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <div class="text-sm text-gray-600 space-y-1">
                                    <p><span class="font-medium">Tipe Akun:</span> {{ rajaOngkirStatus.account_type || 'Starter' }}</p>
                                    <p><span class="font-medium">Koneksi:</span> 
                                        <span :class="rajaOngkirStatus.connected ? 'text-green-600' : 'text-red-600'">
                                            {{ rajaOngkirStatus.connected ? 'Terhubung' : 'Tidak Terhubung' }}
                                        </span>
                                    </p>
                                    <p v-if="rajaOngkirStatus.message" class="text-xs text-gray-500">{{ rajaOngkirStatus.message }}</p>
                                </div>
                            </div>

                            <div class="flex space-x-3">
                                <a
                                    href="/admin/settings/shipping"
                                    class="flex-1 px-4 py-2 bg-orange-600 text-white text-center rounded-lg hover:bg-orange-700 focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors"
                                >
                                    Kelola Pengaturan
                                </a>
                                <button
                                    @click="testRajaOngkir()"
                                    :disabled="testingRajaOngkir"
                                    class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                >
                                    <span v-if="testingRajaOngkir">Testing...</span>
                                    <span v-else>Test Koneksi</span>
                                </button>
                            </div>

                            <div v-if="testResult" class="mt-3 p-3 rounded-lg" 
                                 :class="testResult.success ? 'bg-green-100 border border-green-200' : 'bg-red-100 border border-red-200'">
                                <div class="flex items-center">
                                    <svg v-if="testResult.success" class="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <svg v-else class="w-5 h-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-sm font-medium" :class="testResult.success ? 'text-green-800' : 'text-red-800'">
                                        {{ testResult.message }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bank Accounts Settings -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Rekening Bank</h2>
                                <p class="text-sm text-gray-600">Kelola rekening bank untuk pembayaran transfer</p>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="bg-white p-4 rounded-lg border border-gray-200">
                                <h4 class="font-medium text-gray-900 mb-2">Rekening Bank</h4>
                                <div class="space-y-1 text-sm text-gray-600">
                                    <p><span class="font-medium">Status:</span> <span class="text-green-600">Aktif</span></p>
                                    <p><span class="font-medium">Fungsi:</span> Pembayaran transfer bank</p>
                                    <p><span class="font-medium">Pengaturan:</span> Dapat dikonfigurasi di admin</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex space-x-3">
                            <a
                                href="/admin/bank-accounts"
                                class="flex-1 px-4 py-2 bg-blue-600 text-white text-center rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors"
                            >
                                Kelola Rekening
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Midtrans Settings -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Pengaturan Midtrans</h2>
                                <p class="text-sm text-gray-600">Integrasi sistem pembayaran otomatis</p>
                            </div>
                        </div>

                        <form @submit.prevent="updateMidtrans" class="space-y-4">
                            <div>
                                <label for="merchant_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Merchant ID
                                </label>
                                <input id="merchant_id" v-model="midtransForm.merchant_id" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': midtransErrors.merchant_id }" />
                                <p v-if="midtransErrors.merchant_id" class="mt-1 text-sm text-red-600">{{ midtransErrors.merchant_id }}</p>
                            </div>

                            <div>
                                <label for="client_key" class="block text-sm font-medium text-gray-700 mb-2">
                                    Client Key
                                </label>
                                <input id="client_key" v-model="midtransForm.client_key" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': midtransErrors.client_key }" />
                                <p v-if="midtransErrors.client_key" class="mt-1 text-sm text-red-600">{{ midtransErrors.client_key }}</p>
                            </div>

                            <div>
                                <label for="server_key" class="block text-sm font-medium text-gray-700 mb-2">
                                    Server Key
                                </label>
                                <input id="server_key" v-model="midtransForm.server_key" type="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" :class="{ 'border-red-500': midtransErrors.server_key }" />
                                <p v-if="midtransErrors.server_key" class="mt-1 text-sm text-red-600">{{ midtransErrors.server_key }}</p>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex items-center">
                                    <input id="is_production" v-model="midtransForm.is_production" type="checkbox" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" />
                                    <label for="is_production" class="ml-2 block text-sm text-gray-700">Production Mode</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="is_3ds" v-model="midtransForm.is_3ds" type="checkbox" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" />
                                    <label for="is_3ds" class="ml-2 block text-sm text-gray-700">Enable 3DS</label>
                                </div>
                            </div>

                            <div v-if="!midtransForm.is_production" class="rounded-lg border border-amber-300 bg-amber-50 p-3">
                                <div class="flex items-start">
                                    <input id="sandbox_on_live" v-model="midtransForm.sandbox_on_live" type="checkbox" class="mt-0.5 w-4 h-4 text-amber-600 border-gray-300 rounded focus:ring-amber-500" />
                                    <label for="sandbox_on_live" class="ml-2 block text-sm text-amber-900">
                                        <span class="font-semibold">Mode uji coba di situs live</span><br>
                                        Tampilkan VA/QRIS sandbox ke pembeli untuk menguji alur bayar. Pembayarannya tidak sungguhan dan checkout diberi label "MODE UJI COBA". Matikan setelah selesai menguji.
                                    </label>
                                </div>
                            </div>

                            <div class="p-3 bg-gray-50 border border-gray-200 rounded-lg text-xs text-gray-600">
                                <p class="font-bold mb-1">Notification URL:</p>
                                <p class="font-mono break-all">{{ app.url }}/midtrans/notification</p>
                                <p class="mt-1">Masukkan URL ini di Dashboard Midtrans (Settings > Configuration).</p>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" :disabled="midtransSubmitting" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span v-if="midtransSubmitting">Menyimpan...</span>
                                    <span v-else>Simpan Pengaturan Midtrans<span v-if="midtransDirty"> •</span></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Current Settings Info -->
            <div class="mt-8 bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan Saat Ini</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white p-4 rounded-lg border border-gray-200">
                        <h4 class="font-medium text-gray-900 mb-2">WhatsApp</h4>
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><span class="font-medium">Nomor:</span> {{ whatsapp.number || 'Belum diatur' }}</p>
                            <p><span class="font-medium">Nama Bisnis:</span> {{ whatsapp.business_name || 'Belum diatur' }}</p>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-lg border border-gray-200">
                        <h4 class="font-medium text-gray-900 mb-2">Aplikasi</h4>
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><span class="font-medium">Nama:</span> {{ app.name }}</p>
                            <p><span class="font-medium">URL:</span> {{ app.url }}</p>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-lg border border-gray-200">
                        <h4 class="font-medium text-gray-900 mb-2">RajaOngkir</h4>
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><span class="font-medium">Status:</span> 
                                <span :class="rajaOngkirStatus.enabled ? 'text-green-600' : 'text-red-600'">
                                    {{ rajaOngkirStatus.enabled ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </p>
                            <p><span class="font-medium">Koneksi:</span> 
                                <span :class="rajaOngkirStatus.connected ? 'text-green-600' : 'text-red-600'">
                                    {{ rajaOngkirStatus.connected ? 'Terhubung' : 'Tidak Terhubung' }}
                                </span>
                            </p>
                            <p><span class="font-medium">Tipe:</span> {{ rajaOngkirStatus.account_type }}</p>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-lg border border-gray-200">
                        <h4 class="font-medium text-gray-900 mb-2">Rekening Bank</h4>
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><span class="font-medium">Status:</span> <span class="text-green-600">Aktif</span></p>
                            <p><span class="font-medium">Fungsi:</span> Pembayaran transfer bank</p>
                            <p><span class="font-medium">Pengaturan:</span> Konfigurasi manual</p>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-lg border border-gray-200">
                        <h4 class="font-medium text-gray-900 mb-2">Midtrans</h4>
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><span class="font-medium">Mode:</span> 
                                <span :class="midtrans.is_production ? 'text-green-600' : 'text-blue-600'">
                                    {{ midtrans.is_production ? 'Production' : 'Sandbox (Testing)' }}
                                </span>
                            </p>
                            <p><span class="font-medium">Merchant ID:</span> {{ midtrans.merchant_id || 'Not set' }}</p>
                            <p><span class="font-medium">Client Key:</span> {{ midtrans.client_key ? '********' : 'Not set' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, reactive, watch, computed, onMounted, onUnmounted } from 'vue';
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { getCSRFTokenInfo } from '@/lib/domUtils';
import { Shield } from 'lucide-vue-next';
import { alertSuccess, alertError, toast } from '@/lib/sweetalert';

interface Props {
    whatsapp: {
        number: string;
        business_name: string;
    };
    app: {
        name: string;
        url: string;
    };
    rajaOngkir?: {
        enabled: boolean;
        connected: boolean;
        account_type: string;
        message?: string;
    };
    midtrans: {
        merchant_id: string;
        client_key: string;
        server_key: string;
        is_production: boolean;
        is_sanitized: boolean;
        is_3ds: boolean;
        sandbox_on_live?: boolean;
    };
}

const props = defineProps<Props>();
const page = usePage();



// RajaOngkir status
const rajaOngkirStatus = ref({
    enabled: props.rajaOngkir?.enabled || false,
    connected: props.rajaOngkir?.connected || false,
    account_type: props.rajaOngkir?.account_type || 'Starter',
    message: props.rajaOngkir?.message || ''
});

// Update status when props change
watch(() => props.rajaOngkir, (newStatus: any) => {
    if (newStatus) {
        rajaOngkirStatus.value = {
            enabled: newStatus.enabled || false,
            connected: newStatus.connected || false,
            account_type: newStatus.account_type || 'Starter',
            message: newStatus.message || ''
        };
    }
}, { immediate: true });

const testingRajaOngkir = ref(false);
const testResult = ref<any>(null);

const testRajaOngkir = async (isRetry: boolean = false) => {
    testingRajaOngkir.value = true;
    testResult.value = null;

    try {
        const csrfInfo = await getCSRFTokenInfo();
        
        const response = await fetch('/admin/settings/shipping/test', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                [csrfInfo.header]: csrfInfo.value,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                api_key: 'fa39f5b47d942f0f06a8231bba2b6a78',
                base_url: 'https://api.rajaongkir.com',
                type: 'starter'
            }),
            credentials: 'same-origin'
        });

        if (response.status === 419 && !isRetry) {
            console.log('AdminSettings: CSRF expired, retrying test...');
            await fetch('/cart/count', { credentials: 'same-origin' });
            return await testRajaOngkir(true);
        }

        const result = await response.json();
        testResult.value = result;
        
        if (result.success) {
            rajaOngkirStatus.value.connected = true;
            rajaOngkirStatus.value.message = result.message;
        } else {
            rajaOngkirStatus.value.connected = false;
            rajaOngkirStatus.value.message = result.message;
        }
    } catch (error) {
        console.error('Error testing RajaOngkir:', error);
        testResult.value = {
            success: false,
            message: 'Terjadi kesalahan saat menguji koneksi'
        };
        rajaOngkirStatus.value.connected = false;
        rajaOngkirStatus.value.message = 'Koneksi gagal';
    } finally {
        testingRajaOngkir.value = false;
    }
};

// WhatsApp form
const whatsappForm = reactive({
    number: props.whatsapp.number || '',
    business_name: props.whatsapp.business_name || '',
});

const whatsappErrors = ref<Record<string, string>>({});
const whatsappSubmitting = ref(false);

const updateWhatsApp = async () => {
    whatsappSubmitting.value = true;
    whatsappErrors.value = {};

    try {
        await useForm({
            whatsapp_number: whatsappForm.number,
            business_name: whatsappForm.business_name,
        }).post('/admin/settings/whatsapp', {
            onError: (errors: any) => {
                whatsappErrors.value = errors;
            },
            onSuccess: () => {
                // Reset form with new values
                whatsappForm.number = props.whatsapp.number;
                whatsappForm.business_name = props.whatsapp.business_name;
                whatsappSaved.value = snapshot(whatsappForm);
                alertSuccess('Berhasil!', 'Pengaturan WhatsApp telah diperbarui.');
            },
        });
    } catch (error) {
        console.error('Error updating WhatsApp settings:', error);
    } finally {
        whatsappSubmitting.value = false;
    }
};

// App form
const appForm = reactive({
    name: props.app.name,
    url: props.app.url,
});

const appErrors = ref<Record<string, string>>({});
const appSubmitting = ref(false);

const updateApp = async () => {
    appSubmitting.value = true;
    appErrors.value = {};

    try {
        await useForm({
            app_name: appForm.name,
            app_url: appForm.url,
        }).post('/admin/settings/app', {
            onError: (errors: any) => {
                appErrors.value = errors;
            },
            onSuccess: () => {
                // Reset form with new values
                appForm.name = props.app.name;
                appForm.url = props.app.url;
                appSaved.value = snapshot(appForm);
                alertSuccess('Berhasil!', 'Pengaturan aplikasi telah diperbarui.');
            },
        });
    } catch (error) {
        console.error('Error updating app settings:', error);
    } finally {
        appSubmitting.value = false;
    }
};

// Midtrans form
const midtransForm = reactive({
    merchant_id: props.midtrans.merchant_id || '',
    client_key: props.midtrans.client_key || '',
    server_key: props.midtrans.server_key || '',
    is_production: props.midtrans.is_production,
    is_sanitized: props.midtrans.is_sanitized,
    is_3ds: props.midtrans.is_3ds,
    sandbox_on_live: props.midtrans.sandbox_on_live ?? false,
});

const midtransErrors = ref<Record<string, string>>({});
const midtransSubmitting = ref(false);

const updateMidtrans = async () => {
    midtransSubmitting.value = true;
    midtransErrors.value = {};

    try {
        await useForm({
            merchant_id: midtransForm.merchant_id,
            client_key: midtransForm.client_key,
            server_key: midtransForm.server_key,
            is_production: midtransForm.is_production,
            is_sanitized: midtransForm.is_sanitized,
            is_3ds: midtransForm.is_3ds,
            sandbox_on_live: midtransForm.sandbox_on_live,
        }).post('/admin/settings/midtrans', {
            onError: (errors: any) => {
                midtransErrors.value = errors;
            },
            onSuccess: () => {
                midtransSaved.value = snapshot(midtransForm);
                alertSuccess('Berhasil!', 'Konfigurasi Midtrans telah diperbarui.');
            },
        });
    } catch (error) {
        console.error('Error updating Midtrans settings:', error);
    } finally {
        midtransSubmitting.value = false;
    }
};

// --- Penanda perubahan yang belum disimpan ---
function snapshot(form: object) {
    return JSON.stringify(form);
}
const whatsappSaved = ref(snapshot(whatsappForm));
const appSaved = ref(snapshot(appForm));
const midtransSaved = ref(snapshot(midtransForm));
const whatsappDirty = computed(() => snapshot(whatsappForm) !== whatsappSaved.value);
const appDirty = computed(() => snapshot(appForm) !== appSaved.value);
const midtransDirty = computed(() => snapshot(midtransForm) !== midtransSaved.value);
const unsavedSections = computed(() => [
    whatsappDirty.value && 'WhatsApp',
    appDirty.value && 'Aplikasi',
    midtransDirty.value && 'Midtrans',
].filter(Boolean) as string[]);

// Peringatkan sebelum meninggalkan halaman dengan perubahan yang belum disimpan
const beforeUnload = (e: BeforeUnloadEvent) => {
    if (unsavedSections.value.length) {
        e.preventDefault();
        e.returnValue = '';
    }
};
const removeBeforeListener = router.on('before', (event) => {
    const visit = event.detail.visit;
    // Kiriman formulir di halaman ini sendiri tidak perlu diperingatkan
    if (visit.method !== 'get' || !unsavedSections.value.length) return;
    return window.confirm(`Perubahan ${unsavedSections.value.join(', ')} belum disimpan. Tetap tinggalkan halaman?`);
});
onMounted(() => window.addEventListener('beforeunload', beforeUnload));
onUnmounted(() => {
    window.removeEventListener('beforeunload', beforeUnload);
    removeBeforeListener();
});
</script>
