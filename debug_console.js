// 🔍 Debug Store Couriers - Console Script
// Copy dan paste script ini ke browser console di halaman checkout

console.log('🚀 Debug Store Couriers Console Script Loaded!');

// Debug function untuk store couriers
async function debugStoreCouriers() {
    console.group('🔍 Debug Store Couriers');
    
    try {
        // Check CSRF Token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        console.log('📋 CSRF Token:', csrfToken ? `✅ Found (${csrfToken.length} chars)` : '❌ Not found');
        
        if (!csrfToken) {
            console.error('❌ CSRF Token tidak ditemukan! Store couriers tidak bisa di-test.');
            console.groupEnd();
            return;
        }
        
        // Test API dengan weight 1.5kg
        console.log('🧪 Testing API dengan weight 1.5kg...');
        const response = await fetch('/api/store-couriers/shipping-methods', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ weight: 1.5 })
        });
        
        console.log('📡 Response Status:', response.status, response.statusText);
        console.log('📡 Response Headers:', Object.fromEntries(response.headers.entries()));
        
        if (response.ok) {
            const data = await response.json();
            console.log('✅ API Response Success:', data);
            console.log('📊 Methods Found:', data.methods?.length || 0);
            
            if (data.methods && data.methods.length > 0) {
                console.log('📋 Store Courier Methods:');
                data.methods.forEach((method, index) => {
                    console.log(`  ${index + 1}. ${method.name} - ${method.price} (${method.description})`);
                });
            }
        } else {
            const errorText = await response.text();
            console.error('❌ API Response Error:', errorText);
        }
        
        // Check checkout items weight
        console.log('⚖️ Checking checkout items weight...');
        const checkoutItems = window.checkoutItems || [];
        console.log('📦 Checkout Items:', checkoutItems);
        
        if (checkoutItems.length > 0) {
            const totalWeight = checkoutItems.reduce((weight, item) => {
                const itemWeight = (item.product.weight || 0.5) * item.quantity;
                console.log(`  📦 ${item.product.name}: ${item.product.weight || 0.5}kg × ${item.quantity} = ${itemWeight}kg`);
                return weight + itemWeight;
            }, 0);
            console.log('⚖️ Total Weight Calculated:', totalWeight, 'kg');
        } else {
            console.log('📦 No checkout items found');
        }
        
        // Check shipping methods in component
        console.log('🚚 Checking shipping methods in component...');
        const shippingMethodsElement = document.querySelector('[data-shipping-methods]') || 
                                     document.querySelector('.shipping-dropdown') ||
                                     document.querySelector('[class*="shipping"]');
        
        if (shippingMethodsElement) {
            console.log('✅ Shipping methods element found:', shippingMethodsElement);
        } else {
            console.log('❌ Shipping methods element not found');
        }
        
    } catch (error) {
        console.error('❌ Debug Error:', error);
        console.error('📚 Error Stack:', error.stack);
    }
    
    console.groupEnd();
}

// Debug function untuk weight calculation
function debugWeightCalculation() {
    console.group('⚖️ Debug Weight Calculation');
    
    try {
        // Check if checkoutItems exists in global scope
        const checkoutItems = window.checkoutItems || [];
        console.log('📦 Checkout Items Found:', checkoutItems.length);
        
        if (checkoutItems.length > 0) {
            console.log('📋 Items Details:');
            checkoutItems.forEach((item, index) => {
                console.log(`  ${index + 1}. ${item.product.name}`);
                console.log(`     - Weight: ${item.product.weight || 0.5}kg`);
                console.log(`     - Quantity: ${item.quantity}`);
                console.log(`     - Total Weight: ${(item.product.weight || 0.5) * item.quantity}kg`);
            });
            
            const totalWeight = checkoutItems.reduce((weight, item) => {
                return weight + ((item.product.weight || 0.5) * item.quantity);
            }, 0);
            
            console.log('⚖️ Total Weight:', totalWeight, 'kg');
            console.log('🔢 Weight Type:', typeof totalWeight);
            console.log('✅ Weight Valid:', !isNaN(totalWeight) && isFinite(totalWeight));
        } else {
            console.log('📦 No checkout items found in global scope');
            
            // Try to find in localStorage
            const savedItems = localStorage.getItem('checkoutItems');
            if (savedItems) {
                try {
                    const parsedItems = JSON.parse(savedItems);
                    console.log('💾 Found items in localStorage:', parsedItems);
                } catch (e) {
                    console.log('❌ Error parsing localStorage items:', e);
                }
            }
        }
        
    } catch (error) {
        console.error('❌ Weight Calculation Debug Error:', error);
    }
    
    console.groupEnd();
}

// Debug function untuk network requests
function debugNetworkRequests() {
    console.group('🌐 Debug Network Requests');
    
    console.log('📡 Current URL:', window.location.href);
    console.log('🔒 Protocol:', window.location.protocol);
    console.log('🏠 Host:', window.location.host);
    console.log('🛣️ Path:', window.location.pathname);
    console.log('🌍 User Agent:', navigator.userAgent);
    console.log('📶 Online Status:', navigator.onLine ? '🟢 Online' : '🔴 Offline');
    
    // Check if we're on checkout page
    if (window.location.pathname.includes('checkout')) {
        console.log('✅ On checkout page');
    } else {
        console.log('❌ Not on checkout page');
    }
    
    console.groupEnd();
}

// Debug function untuk Vue component state
function debugVueComponent() {
    console.group('⚛️ Debug Vue Component State');
    
    try {
        // Try to find Vue component data
        const vueElements = document.querySelectorAll('[data-v-]');
        console.log('🔍 Vue Elements Found:', vueElements.length);
        
        // Look for shipping methods in DOM
        const shippingElements = document.querySelectorAll('[class*="shipping"], [class*="Shipping"]');
        console.log('🚚 Shipping Elements Found:', shippingElements.length);
        
        shippingElements.forEach((el, index) => {
            console.log(`  ${index + 1}.`, el.className, el.textContent?.substring(0, 100));
        });
        
        // Check for any shipping data attributes
        const dataAttributes = document.querySelectorAll('[data-*]');
        const shippingDataAttrs = Array.from(dataAttributes).filter(el => 
            el.getAttributeNames().some(attr => attr.includes('shipping') || attr.includes('Shipping'))
        );
        console.log('📊 Shipping Data Attributes Found:', shippingDataAttrs.length);
        
    } catch (error) {
        console.error('❌ Vue Component Debug Error:', error);
    }
    
    console.groupEnd();
}

// Main debug function
function runFullDebug() {
    console.log('🚀 Starting Full Debug...');
    console.log('⏰ Timestamp:', new Date().toISOString());
    
    debugNetworkRequests();
    debugWeightCalculation();
    debugVueComponent();
    
    // Run API test after a delay
    setTimeout(() => {
        debugStoreCouriers();
    }, 1000);
}

// Export functions to global scope
window.debugStoreCouriers = debugStoreCouriers;
window.debugWeightCalculation = debugWeightCalculation;
window.debugNetworkRequests = debugNetworkRequests;
window.debugVueComponent = debugVueComponent;
window.runFullDebug = runFullDebug;

console.log('📚 Available Debug Functions:');
console.log('  - debugStoreCouriers()     : Test store couriers API');
console.log('  - debugWeightCalculation() : Check weight calculation');
console.log('  - debugNetworkRequests()   : Check network status');
console.log('  - debugVueComponent()      : Check Vue component state');
console.log('  - runFullDebug()           : Run all debug functions');

console.log('💡 Run: runFullDebug() to start debugging!');
