<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { 
    ArrowLeft, 
    Headphones, 
    ShoppingBag, 
    User, 
    Package, 
    Phone,
    MessageCircle,
    Mail,
    Clock,
    MapPin,
    ChevronRight
} from 'lucide-vue-next';

interface HelpItem {
    id: string;
    title: string;
    description: string;
}

interface HelpCategory {
    id: string;
    title: string;
    icon: string;
    items: HelpItem[];
}

interface ContactInfo {
    whatsapp: string;
    email: string;
    phone: string;
    hours: string;
    address: string;
}

interface Props {
    helpCategories: HelpCategory[];
    contactInfo: ContactInfo;
}

const props = defineProps<Props>();

const getIcon = (iconName: string) => {
    switch (iconName) {
        case 'shopping-bag':
            return ShoppingBag;
        case 'user':
            return User;
        case 'package':
            return Package;
        case 'phone':
            return Phone;
        default:
            return Headphones;
    }
};

</script>

<template>
    <StoreLayout>
        <SEO 
            title="Bantuan - Daeng Digital Printing"
            description="Pusat bantuan Daeng Digital Printing. Temukan jawaban untuk pertanyaan Anda tentang pemesanan, pengiriman, pembayaran, dan layanan cetak kami."
            keywords="bantuan, customer service, FAQ, pusat bantuan, digital printing makassar"
            url="https://daengdigitalprinting.com/help"
        />
        
        <div class="min-h-screen bg-gray-50">
            <!-- Header -->
            <div class="bg-white border-b border-gray-200 px-4 py-3">
                <div class="flex items-center space-x-3">
                    <Link href="/account" class="text-gray-600 hover:text-gray-800">
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <div class="flex items-center space-x-2">
                        <Headphones class="w-6 h-6 text-green-600" />
                        <h1 class="text-lg font-bold text-gray-900">Bantuan</h1>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="px-4 py-6">
                <!-- Contact Info Card -->
                <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-lg p-4 mb-6 text-white">
                    <div class="flex items-center space-x-3 mb-3">
                        <Headphones class="w-6 h-6" />
                        <h2 class="text-lg font-bold">Daeng Digital Printing Care</h2>
                    </div>
                    <p class="text-sm opacity-90 mb-4">
                        Tim customer service kami siap membantu Anda 24/7
                    </p>
                    
                    <div class="space-y-2">
                        <div class="flex items-center space-x-2">
                            <MessageCircle class="w-4 h-4" />
                            <span class="text-sm">{{ contactInfo.whatsapp }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <Mail class="w-4 h-4" />
                            <span class="text-sm">{{ contactInfo.email }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <Phone class="w-4 h-4" />
                            <span class="text-sm">{{ contactInfo.phone }}</span>
                        </div>
                    </div>
                </div>

                <!-- Help Categories -->
                <div class="space-y-4">
                    <div 
                        v-for="category in helpCategories" 
                        :key="category.id"
                        class="bg-white rounded-lg border border-gray-200 overflow-hidden"
                    >
                        <div class="p-4 border-b border-gray-100">
                            <div class="flex items-center space-x-3">
                                <component 
                                    :is="getIcon(category.icon)" 
                                    class="w-5 h-5 text-green-600" 
                                />
                                <h3 class="font-semibold text-gray-900">{{ category.title }}</h3>
                            </div>
                        </div>
                        
                        <div class="divide-y divide-gray-100">
                            <div 
                                v-for="item in category.items" 
                                :key="item.id"
                                class="p-4 hover:bg-gray-50 transition-colors"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900 mb-1">{{ item.title }}</h4>
                                        <p class="text-sm text-gray-600">{{ item.description }}</p>
                                    </div>
                                    <ChevronRight class="w-4 h-4 text-gray-400" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Contact Info -->
                <div class="mt-6 bg-white rounded-lg border border-gray-200 p-4">
                    <h3 class="font-semibold text-gray-900 mb-3">Informasi Tambahan</h3>
                    
                    <div class="space-y-3">
                        <div class="flex items-start space-x-3">
                            <Clock class="w-4 h-4 text-gray-400 mt-0.5" />
                            <div>
                                <span class="text-sm font-medium text-gray-900">Jam Operasional</span>
                                <p class="text-sm text-gray-600">{{ contactInfo.hours }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-3">
                            <MapPin class="w-4 h-4 text-gray-400 mt-0.5" />
                            <div>
                                <span class="text-sm font-medium text-gray-900">Alamat Kantor</span>
                                <p class="text-sm text-gray-600">{{ contactInfo.address }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mt-6 space-y-3">
                    <button class="w-full bg-green-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-green-700 transition-colors flex items-center justify-center space-x-2">
                        <MessageCircle class="w-5 h-5" />
                        <span>Chat WhatsApp</span>
                    </button>
                    
                    <button class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 transition-colors flex items-center justify-center space-x-2">
                        <Mail class="w-5 h-5" />
                        <span>Kirim Email</span>
                    </button>
                </div>
            </div>
        </div>
    </StoreLayout>
</template> 
