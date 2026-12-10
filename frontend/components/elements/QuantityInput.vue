<template>
    <div class="product-details-quantity">
        <div class="input-group input-spinner">
            <div class="input-group-prepend">
                <button
                    style="min-width: 26px"
                    class="btn btn-decrement btn-spinner"
                    @click="decrement"
                    type="button"
                >
                    <i class="icon-minus"></i>
                </button>
            </div>
            <input
                type="text"
                class="form-control text-center"
                required
                placeholder
                v-model="current"
                @change="setCurrent($event)"
                @input="validateInput"
            />
            <div class="input-group-append">
                <button
                    style="min-width: 26px"
                    class="btn btn-increment btn-spinner"
                    @click="increment"
                    type="button"
                >
                    <i class="icon-plus"></i>
                </button>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    props: {
        product: {
            type: Object
        },
        cartProduct: {
            type: Boolean
        }
    },
    data: function() {
        return {
            current: this.cartProduct
                ? this.product.quantity
                : this.product.moq || this.product.minimum_quantity || 1
        };
    },
    watch: {
        product: function() {
            this.current = this.cartProduct
                ? this.product.quantity
                : this.product.moq || this.product.minimum_quantity || 1;
        }
    },

    methods: {
        increment() {
            const maxQty =
                this.product.maximum_quantity || this.product.stock || 999;
            if (this.current < maxQty) {
                this.current++;
                this.$emit('change-qty', this.current);

                this.$store.dispatch('cart/updateCart', [
                    {
                        id: this.product.id,
                        quantity: this.current
                    }
                ]);
            }
        },
        decrement() {
            const minQty =
                this.product.moq || this.product.minimum_quantity || 1;
            if (this.current > minQty) {
                this.current--;
                this.$emit('change-qty', this.current);

                this.$store.dispatch('cart/updateCart', [
                    {
                        id: this.product.id,
                        quantity: this.current
                    }
                ]);
            }
        },
        validateInput() {
            const minQty =
                this.product.moq || this.product.minimum_quantity || 1;
            const maxQty =
                this.product.maximum_quantity || this.product.stock || 999;

            let value = parseInt(this.current);
            if (isNaN(value) || value < minQty) {
                this.current = minQty;
            } else if (value > maxQty) {
                this.current = maxQty;
            } else {
                this.current = value;
            }
            this.$emit('change-qty', this.current);
        },
        setCurrent(e) {
            const minQty =
                this.product.moq || this.product.minimum_quantity || 1;
            const maxQty =
                this.product.maximum_quantity || this.product.stock || 999;

            let value = parseInt(e.target.value);
            if (isNaN(value) || value < minQty) {
                value = minQty;
            } else if (value > maxQty) {
                value = maxQty;
            }

            this.current = value;
            this.$emit('change-qty', this.current);
            this.$store.dispatch('cart/updateCart', [
                {
                    id: this.product.id,
                    quantity: this.current
                }
            ]);
        }
    }
};
</script>
