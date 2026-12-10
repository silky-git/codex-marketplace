<template>
    <div class="">
        <Modal :showCancelButton="false" class="">
            <div class="dark:bg-schemePrimary-black dark:text-white h-full">
                <div class="w-full h-14 flex justify-between items-center px-6 bg-gray-100">
                    <span class="text-schemePrimary-black font-bold text-xl">
                        {{ ProductModifiers.name }} {{ currency.symbol ?? "元" }} {{ ProductModifiers.price + total_modifiers }}
                    </span>
                    <span class="cursor-pointer" @click="$emit('closeProductModifiersComponent', false)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M4.38913 4.42372C4.63861 4.17508 4.9768 4.03542 5.3294 4.03542C5.682 4.03542 6.02019 4.17508 6.26967 4.42372L11.9823 10.1242L17.6948 4.42372C17.8575 4.24895 18.0643 4.12118 18.2936 4.05388C18.5229 3.98658 18.7662 3.98225 18.9977 4.04133C19.2293 4.10041 19.4406 4.22072 19.6094 4.38959C19.7782 4.55846 19.8982 4.76963 19.9568 5.00085C20.0161 5.23167 20.012 5.47415 19.9448 5.70282C19.8777 5.93148 19.7501 6.13787 19.5754 6.30029L13.8628 12.0008L19.5754 17.7013C19.7505 17.8636 19.8786 18.07 19.946 18.2988C20.0134 18.5276 20.0178 18.7704 19.9586 19.0014C19.8994 19.2325 19.7788 19.4434 19.6096 19.6118C19.4404 19.7802 19.2287 19.9 18.997 19.9585C18.7657 20.0176 18.5227 20.0135 18.2936 19.9465C18.0644 19.8796 17.8576 19.7522 17.6948 19.5779L11.9823 13.8774L6.26967 19.5779C6.01729 19.8123 5.68366 19.9399 5.33893 19.934C4.99419 19.928 4.66518 19.789 4.42106 19.546C4.17758 19.3024 4.03822 18.9741 4.03226 18.6301C4.02631 18.2861 4.15422 17.9531 4.38913 17.7013L10.1017 12.0008L4.38913 6.30029C4.13996 6.05133 4 5.71386 4 5.362C4 5.01015 4.13996 4.67268 4.38913 4.42372Z"
                                fill="#888585" />
                        </svg>
                    </span>
                </div>
                <div class="w-full flex justify-between items-center p-4 px-6">
                    <span class="text-schemePrimary-black font-semibold text-lg">
                        Quantity
                    </span>
                    <div class="inline-flex gap-3">
                        <button @click="quantity > 0 ? quantity-- : quantity"
                            class="p-1 rounded inline-flex justify-center text-schemePrimary-blue border border-schemePrimary-blue my-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-7 md:w-7" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" />
                            </svg>
                        </button>

                        <div
                            class="justify-center items-stretch bg-blue-800 bg-opacity-10 flex max-w-[67px] flex-col px-7 py-2 rounded-md">
                            <div class="text-stone-900 text-center text-base leading-5 whitespace-nowrap">
                                {{ quantity }}
                            </div>
                            <div class="bg-stone-300 flex shrink-0 h-px flex-col rounded-xl"></div>
                        </div>
                        <button @click="quantity++"
                            class="p-1 rounded inline-flex justify-center bg-schemePrimary-blue text-white my-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-7 md:w-7" fill=" none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="w-full grid grid-cols-2 gap-2 px-6">
                    <div class="flex justify-between items-center">
                        <!-- product-price -->
                        <div class="">
                            <span class="text-schemePrimary-black font-semibold text-lg dark:text-white my-2">
                                <money name="total_amount" :value="ProductModifiers.price" v-bind="{
                                    decimal: currency.decimal_mark,
                                    thousands: currency.thousands_separator,
                                    prefix: currency.symbol_first
                                        ? currency.symbol
                                        : '',
                                    suffix: !currency.symbol_first
                                        ? currency.symbol
                                        : '',
                                    precision: parseInt(currency.precision),
                                    masked: true,
                                }" masked disabled class="disabled-money" style="
                                        height: unset;
                                        width: 100%;
                                        padding: 0px;
                                    "></money>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="scrollbar overflow-y-scroll" style="height: 50vh">

                    <p class="w-full grid grid-cols-2 gap-2 px-6">{{ components_list }}</p>

                    <hr>

                    <div v-if="ProductModifiers.components.length > 0">
                        <!-- <div class="text-lg font-semibold text-schemePrimary-blue text-start mx-6 dark:text-white">
                            {{
                                translations.component
                                    ? translations.component
                                    : "Components"
                            }}
                        </div> -->

                        <!-- temp hide components increase and decrease -->

                        <div v-for="component in ProductModifiers.components" :key="component.item_id"
                            class="my-2 flex justify-between items-start mx-6" v-show="false">
                            <div class="font-semibold text-black dark:text-white">
                                {{ component.name }}
                            </div>

                            <div class="inline-flex gap-3">
                                <button @click="
                                    component.quantity > 0
                                        ? component.quantity--
                                        : component.quantity
                                    "
                                    class="p-1 rounded inline-flex justify-center text-schemePrimary-blue border border-schemePrimary-blue my-auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" />
                                    </svg>
                                </button>
                                <span class="font-bold my-auto h-4 w-4">{{
                                    component.quantity
                                }}</span>

                                <button @click="
                                    component.quantity <
                                        component.max_quantity
                                        ? component.quantity++
                                        : component.quantity
                                    "
                                    class="p-1 rounded inline-flex justify-center bg-schemePrimary-blue text-white my-auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div v-for="modifier in ProductModifiers.modifiers" :key="modifier.group_id"
                        class="my-2 flex flex-col justify-start items-start mx-6">
                        <div class="text-lg font-semibold text-black dark:text-white">
                            {{ modifier.group_name }}
                        </div>
                        <!-- radio modifier -->
                        <div class="my-2 grid grid-cols-1 divide-y w-full">
                            <div v-for="option in modifier.modifiers" :key="option.id"
                                class="flex items-center justify-between py-2">
                                <div v-if="option.type == 'radiobutton'" class="flex items-center py-2">
                                    <input :id="option.id + 'radio'" type="radio" :value="option"
                                        v-model="modifier.selected_option" :name="'radio' + modifier.group_id" @change="
                                            addToArray(
                                                modifier.group_id,
                                                option
                                            )
                                            "
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" />
                                    <label :for="option.id + 'option'"
                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ option.name
                                        }}</label>
                                </div>
                                <div v-if="option.type == 'checkbox'" class="flex items-center py-2">
                                    <input :id="option.id + 'checkbox'" type="checkbox" :value="option"
                                        v-model="modifier.selected_option" :name="'checkbox' + option.name" @change="
                                            addToArray(
                                                modifier.group_id,
                                                option
                                            )
                                            "
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" />
                                    <label :for="option.id + 'option'"
                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ option.name
                                        }}</label>
                                </div>
                                <div v-if="
                                    option.type == 'radiobutton' ||
                                    option.type == 'checkbox'
                                " class="inline-flex gap-3">
                                    <span class="text-schemePrimary-blue dark:text-white my-2">
                                        <money name="total_amount" :value="option.price" v-bind="{
                                            decimal: currency.decimal_mark,
                                            thousands:
                                                currency.thousands_separator,
                                            prefix: currency.symbol_first
                                                ? currency.symbol
                                                : '',
                                            suffix: !currency.symbol_first
                                                ? currency.symbol
                                                : '',
                                            precision: parseInt(
                                                currency.precision
                                            ),
                                            masked: true,
                                        }" masked disabled class="disabled-money" style="
                                                height: unset;
                                                width: 100%;
                                                padding: 0px;
                                                text-align: end;
                                            "></money>
                                    </span>
                                </div>
                                <span v-if="option.type == 'counter'"
                                    class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ option.name
                                    }}</span>
                                <div v-if="option.type == 'counter'" class="inline-flex gap-3">
                                    <span class="text-schemePrimary-blue dark:text-white my-2">
                                        <money name="total_amount" :value="option.price" v-bind="{
                                            decimal: currency.decimal_mark,
                                            thousands:
                                                currency.thousands_separator,
                                            prefix: currency.symbol_first
                                                ? currency.symbol
                                                : '',
                                            suffix: !currency.symbol_first
                                                ? currency.symbol
                                                : '',
                                            precision: parseInt(
                                                currency.precision
                                            ),
                                            masked: true,
                                        }" masked disabled class="disabled-money" style="
                                                height: unset;
                                                width: 100%;
                                                padding: 0px;
                                                text-align: end;
                                            "></money>
                                    </span>
                                    <button @click="
                                        option.quantity > 0
                                            ? option.quantity--
                                            : option.quantity;
                                    addToArray(
                                        modifier.group_id,
                                        option
                                    );
                                    "
                                        class="p-1 rounded inline-flex justify-center text-schemePrimary-blue border border-schemePrimary-blue my-auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" />
                                        </svg>
                                    </button>
                                    <span class="font-bold my-auto h-4 w-4">{{
                                        option.quantity
                                    }}</span>

                                    <button @click="
                                        option.quantity < option.limit
                                            ? option.quantity++
                                            : option.quantity;
                                    addToArray(
                                        modifier.group_id,
                                        option
                                    );
                                    "
                                        class="p-1 rounded inline-flex justify-center bg-schemePrimary-blue text-white my-auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- <button type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded-md" @click="resetOptions(modifier.group_id)">
                            Reset
                        </button> -->
                    </div>
                    <div class="flex justify-between mx-6">
                        <span class="text-lg font-semibold text-black dark:text-white">Add Note</span>
                        <span class="text-sm">Add Special Request</span>
                    </div>
                    <div class="mx-6 mb-4">
                        <textarea id="message" rows="4"
                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg dark:bg-black border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder=""></textarea>
                    </div>
                </div>
                <div class="flex flex-col">
                    <button type="button" @click="
                        addProductToCart();
                    $emit('closeProductModifiersComponent', false);
                    "
                        class="m-6 w-max md:w-modal justify-center gap-2 px-5 py-2 capitalize font-medium border hover:border-schemePrimary-blue hover:text-schemePrimary-blue text-white bg-schemePrimary-blue hover:bg-white rounded-md">
                        {{
                            translations.addToCart
                                ? translations.addToCart
                                : "Add To Cart"
                        }} - {{ currency.symbol ?? "元" }} {{ProductModifiers.price + total_modifiers }}
                    </button>
                    <button type="button" @click="$emit('closeProductModifiersComponent', false)"
                        class="m-6 w-max md:w-modal capitalize justify-center my-2 gap-2 px-5 py-2 font-medium border border-schemePrimary-blue text-schemePrimary-blue hover:text-white hover:bg-schemePrimary-blue dark:border-white dark:text-white rounded-md">
                        {{
                            translations.cancel ? translations.cancel : "cancel"
                        }}
                    </button>
                </div>
            </div>
        </Modal>
    </div>
</template>
<script>
// import toastNotify from "../mixins/notification.js";
import Modal from "./../partials/ModalComponent";
import { Money } from "v-money";

export default {
    components: {
        Money,
        Modal,
    },
    props: {
        translations: {
            type: Object,
            default: function () {
                return {};
            },
        },
        Product: {
            type: Object,
            default: function () {
                return {};
            },
        },
        currency: {
            type: Object,
            default: function () {
                return {
                    decimal_mark: ".",
                    precision: 2,
                    symbol: "$",
                    symbol_first: 1,
                    thousands_separator: ",",
                };
            },
        },
    },
    data() {
        return {
            ProductModifiers: this.Product,
            quantity: 1,
            modifiersPrices: 0,
            modifiersNames: [],
            item_modifiers_ids: [],
            componentsNAme: [],
            item_components_ids: [],
            options_defualt: [],
            selected_options: [],
            component_quantity: 0,
            components: [],
            total_modifiers: 0,
            components_list: "",
        };
    },
    watch: {
        Product() {
            this.component_quantity = this.Product.component.quantity;
        },
    },
    methods: {
        // It works by charm. Don't touch it.
        addToArray(group_id, obj) {
            obj.group_id = group_id;

            if (obj.type === "radiobutton") {
                const index = this.selected_options.findIndex(
                    (item) => item.id === obj.id && item.group_id === group_id
                );
                if (index > -1) {
                    this.selected_options.splice(index, 1);
                } else {
                    this.selected_options = this.selected_options.filter(
                        (item) =>
                            item.type !== "radiobutton" ||
                            item.group_id !== group_id
                    );
                }
                this.selected_options.push(obj);
            } else if (obj.type === "checkbox") {
                const index = this.selected_options.findIndex(
                    (item) => item.id === obj.id && item.group_id === group_id
                );
                if (index > -1) {
                    this.selected_options.splice(index, 1);
                } else {
                    this.selected_options.push(obj);
                }
            } else if (obj.type === "counter") {
                const index = this.selected_options.findIndex(
                    (item) => item.id === obj.id && item.group_id === group_id
                );
                if (index > -1) {
                    this.selected_options.splice(index, 1);
                }
                this.selected_options.push(obj);
            }

            // set total modifiers amount from selected options
            this.total_modifiers = this.selected_options.reduce(
                (acc, option) => acc + Number(option.price * option.quantity),
                0
            );
        },



        // resetOptions(group_id) {
        //     this.selected_options = this.selected_options.filter(
        //         (item) => item.group_id !== group_id
        //     );
        // },

        addProductToCart() {
            const components = this.ProductModifiers.components;
            components.forEach((item) => {
                if (item.quantity < item.max_quantity) {
                    let defQTY = item.max_quantity - item.quantity;
                    const name = `minus ${defQTY} ${item.name} `;
                    this.componentsNAme.push(name);
                    this.item_components_ids.push(item);
                }
            });

            const modifiers = this.ProductModifiers.modifiers;

            // for each modifiers group
            modifiers.forEach((element) => {
                // for each modifier in a group
                element.modifiers.forEach((modifier) => {
                    if (modifier.type === "counter") {
                        this.selected_options.forEach((option) => {
                            if (
                                option.id === modifier.id &&
                                option.group_id === element.group_id &&
                                option.quantity > 0
                            ) {
                                const name = `extra ${option.quantity} ${option.name}`;
                                this.modifiersNames.push(name);
                                this.item_modifiers_ids.push(option);
                                this.ProductModifiers.price += Number(
                                    option.price * option.quantity
                                );
                            }
                        });
                    } else if (modifier.type === "radiobutton") {
                        this.selected_options.forEach((option) => {
                            if (
                                option.id === modifier.id &&
                                option.group_id === element.group_id
                            ) {
                                this.ProductModifiers.price += Number(
                                    modifier.price
                                );
                                this.modifiersNames.push(modifier.name);
                                this.item_modifiers_ids.push(option);
                            }
                        });
                    } else if (modifier.type === "checkbox") {
                        this.selected_options.forEach((option) => {
                            if (
                                option.id === modifier.id &&
                                option.group_id === element.group_id
                            ) {
                                this.ProductModifiers.price += Number(
                                    modifier.price
                                );
                                this.modifiersNames.push(modifier.name);
                                this.item_modifiers_ids.push(option);
                            }
                        });
                    }
                });
            });

            const Product = {
                ...this.ProductModifiers,
                modifiersPrices: this.modifiersPrices,
                modifiersNames: this.modifiersNames.sort().toString(),
                item_modifiers_ids: this.item_modifiers_ids,
                itmIdStr: this.item_modifiers_ids.sort().toString(),
                componentsNAme: this.componentsNAme.sort().toString(),
                item_components_ids: this.item_components_ids.sort().toString(),
            };

            // console.log(Product);
            // console.log(this.ProductModifiers);

            this.$emit("addToCart", Product, this.quantity);
            this.resetOptions();
        },
        // set counter modifier quantity
        addCounterOption(modifier, option, value, group_id) {
            option.group_id = group_id;

            let optionIndex = this.selected_options.findIndex(
                (obj) => obj.id === option.id && obj.group_id === group_id
            );

            // Remove the option and add it again with the new quantity
            if (optionIndex >= 0) {
                this.selected_options.splice(optionIndex, 1);
                this.selected_options.push(option);
            } else {
                this.selected_options.push(option);
            }

            // let modifierIndex = this.ProductModifiers.modifiers.findIndex((obj) => obj.id === modifier.id);
            // if (this.ProductModifiers.modifiers[modifierIndex].selected_option.length > 0) {
            //     let optionIndex = this.ProductModifiers.modifiers[modifierIndex].selected_option.findIndex((obj) => obj.id === option.id);
            //     if (optionIndex >= 0) {
            //         this.ProductModifiers.modifiers[modifierIndex].selected_option[optionIndex].quantity = value;
            //     } else {
            //         this.ProductModifiers.modifiers[modifierIndex].selected_option.push({ ...option, quantity: value })
            //     }
            // } else {
            //     this.ProductModifiers.modifiers[modifierIndex].selected_option.push({ ...option, quantity: value })
            // }
        },
        // checked defualt option
        // checkedDefualtOption() {
        //     for (var i = 0; i < this.ProductModifiers.modifiers.length; i++) {
        //         if (this.ProductModifiers.modifiers[i].type == "counter") {
        //             let options = this.ProductModifiers.modifiers[i].options;
        //             options.forEach(element => {
        //                 if (element.is_default) {
        //                     return this.ProductModifiers.modifiers[i].selected_option.push(element);
        //                 }
        //             });
        //         }
        //         else if (this.ProductModifiers.modifiers[i].type == "radiobutton") {
        //             let options = this.ProductModifiers.modifiers[i].options;
        //             options.forEach(element => {
        //                 if (element.is_default) {
        //                     return this.ProductModifiers.modifiers[i].selected_option = element;
        //                 }
        //             });
        //         }
        //         else if (this.ProductModifiers.modifiers[i].type == "checkbox") {
        //             let options = this.ProductModifiers.modifiers[i].options;
        //             options.forEach(element => {
        //                 if (element.is_default) {
        //                     return this.ProductModifiers.modifiers[i].selected_option.push(element);
        //                 }
        //             });
        //         }
        //     };
        // },
        // remove the default option checkRemovedOption
        // getDefualtOption() {
        //     this.ProductModifiers.modifiers.forEach(element => {
        //         element.options.forEach(opt => {
        //             if (opt.is_default) {
        //                 this.options_defualt.push(opt)
        //             }
        //         });
        //     });
        // },
        // reset model
        resetOptions() {
            for (var i = 0; i < this.ProductModifiers.modifiers.length; i++) {
                let options = this.ProductModifiers.modifiers[i].modifiers;
                options.forEach(() => {
                    this.ProductModifiers.modifiers[i].selected_option = [];
                });
                if (this.ProductModifiers.modifiers[i].type == "counter") {
                    let options = this.ProductModifiers.modifiers[i].modifiers;
                    options.forEach((element) => {
                        return (element.quantity = element.defulat_quantity);
                    });
                }
            }

            for (var i = 0; i < this.ProductModifiers.components.length; i++) {
                this.ProductModifiers.components[i].quantity =
                    this.ProductModifiers.components[i].max_quantity;
            }
        },
        formatComponents() {
            // Check if components are available and not empty
            if (this.ProductModifiers.components.length === 0) {
                this.components_list = 'No components available';
                return;
            }

            // Format components into a comma-separated string
            this.components_list = this.ProductModifiers.components
                .map(component => `${component.name} x ${component.quantity}`)
                .join(', ');
        },
    },

    mounted() {
        this.resetOptions();
        this.ProductModifiers = this.Product;
        // this.checkedDefualtOption();
        // this.getDefualtOption();
        this.item_modifiers_ids = [];

        // set counter modifier quantity to 0
        const modifiers = this.ProductModifiers.modifiers;
        // for each modifiers group
        modifiers.forEach((element) => {
            // for each modifier in a group
            element.modifiers.forEach((modifier) => {
                if (modifier.type === "counter") {
                    modifier.quantity = 0;
                } else {
                    modifier.quantity = 1;
                }
            });
        });

        this.formatComponents();

    },

    created() {
        this.component_quantity = this.Product.component.quantity;
    },
};
</script>
<style lang="scss"></style>
