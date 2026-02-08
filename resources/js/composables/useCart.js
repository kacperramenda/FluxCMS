import { ref, computed, watch } from "vue";

const CART_STORAGE_KEY = "flux_cms_cart";

// Shared state across all component instances
const cartItems = ref([]);
const isInitialized = ref(false);

// Initialize cart from localStorage
const initCart = () => {
    if (!isInitialized.value) {
        try {
            const stored = localStorage.getItem(CART_STORAGE_KEY);
            if (stored) {
                cartItems.value = JSON.parse(stored);
            }
            isInitialized.value = true;
        } catch (error) {
            console.error("Failed to load cart from localStorage:", error);
            cartItems.value = [];
        }
    }
};

// Save cart to localStorage
const saveCart = () => {
    try {
        localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cartItems.value));
    } catch (error) {
        console.error("Failed to save cart to localStorage:", error);
    }
};

// Watch for changes and save to localStorage
watch(cartItems, saveCart, { deep: true });

export function useCart() {
    initCart();

    const totalItems = computed(() => {
        return cartItems.value.reduce((sum, item) => sum + item.quantity, 0);
    });

    const totalPrice = computed(() => {
        return cartItems.value
            .reduce(
                (sum, item) => sum + parseFloat(item.price) * item.quantity,
                0,
            )
            .toFixed(2);
    });

    const addToCart = (product, quantity = 1) => {
        const existingItem = cartItems.value.find(
            (item) => item.id === product.id,
        );

        if (existingItem) {
            existingItem.quantity += quantity;
        } else {
            cartItems.value.push({
                id: product.id,
                title: product.title,
                slug: product.slug,
                price: parseFloat(product.price),
                image: product.image_url || product.image,
                quantity: quantity,
            });
        }

        // Show success notification
        console.log(`Added ${quantity}x ${product.title} to cart`);

        return true;
    };

    const removeFromCart = (productId) => {
        const index = cartItems.value.findIndex(
            (item) => item.id === productId,
        );
        if (index > -1) {
            cartItems.value.splice(index, 1);
        }
    };

    const updateQuantity = (productId, quantity) => {
        const item = cartItems.value.find((item) => item.id === productId);
        if (item) {
            if (quantity <= 0) {
                removeFromCart(productId);
            } else {
                item.quantity = quantity;
            }
        }
    };

    const increaseQuantity = (productId) => {
        const item = cartItems.value.find((item) => item.id === productId);
        if (item) {
            item.quantity++;
        }
    };

    const decreaseQuantity = (productId) => {
        const item = cartItems.value.find((item) => item.id === productId);
        if (item && item.quantity > 1) {
            item.quantity--;
        } else if (item && item.quantity === 1) {
            removeFromCart(productId);
        }
    };

    const clearCart = () => {
        cartItems.value = [];
    };

    return {
        cartItems,
        totalItems,
        totalPrice,
        addToCart,
        removeFromCart,
        updateQuantity,
        increaseQuantity,
        decreaseQuantity,
        clearCart,
    };
}
