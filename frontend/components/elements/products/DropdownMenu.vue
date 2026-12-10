<template>
    <div class="dropdownn">
        <button
            @click="toggleDropdown"
            class=" d-flex align-items-center border border-primary my-2"
            id="my-svg"
            title="Add Address"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 24 24"
            >
                <path
                    d="M14.75 11.75H9.25C8.84 11.75 8.5 11.41 8.5 11C8.5 10.59 8.84 10.25 9.25 10.25H14.75C15.16 10.25 15.5 10.59 15.5 11C15.5 11.41 15.16 11.75 14.75 11.75Z"
                    class="fillSVG"
                />
                <path
                    d="M12 14.5C11.59 14.5 11.25 14.16 11.25 13.75V8.25C11.25 7.84 11.59 7.5 12 7.5C12.41 7.5 12.75 7.84 12.75 8.25V13.75C12.75 14.16 12.41 14.5 12 14.5Z"
                    class="fillSVG"
                />
                <path
                    d="M11.9997 22.76C10.5197 22.76 9.02969 22.2 7.86969 21.09C4.91969 18.25 1.65969 13.72 2.88969 8.33C3.99969 3.44 8.26969 1.25 11.9997 1.25C11.9997 1.25 11.9997 1.25 12.0097 1.25C15.7397 1.25 20.0097 3.44 21.1197 8.34C22.3397 13.73 19.0797 18.25 16.1297 21.09C14.9697 22.2 13.4797 22.76 11.9997 22.76ZM11.9997 2.75C9.08969 2.75 5.34969 4.3 4.35969 8.66C3.27969 13.37 6.23969 17.43 8.91969 20C10.6497 21.67 13.3597 21.67 15.0897 20C17.7597 17.43 20.7197 13.37 19.6597 8.66C18.6597 4.3 14.9097 2.75 11.9997 2.75Z"
                    class="fillSVG"
                />
            </svg>
            <span v-if="fullText" class=" mx-2">
                {{ $t('address.SelectAddress') }}
            </span>
        </button>

        <ul v-if="isOpen" class="dropdownn-menu scrollbar">
            <li
                v-for="item in options"
                :key="item.id"
                @click="selectItem(item)"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="20"
                    height="20"
                    viewBox="0 0 20 20"
                    fill="none"
                >
                    <path
                        d="M15.0845 5.08475C15.0845 2.28102 12.8035 0 9.99978 0C7.19606 0 4.91504 2.28102 4.91504 5.08475C4.91504 7.77424 7.01504 9.97661 9.6608 10.1522V19.661C9.6608 19.8485 9.81267 20 9.99978 20C10.1869 20 10.3388 19.8485 10.3388 19.661V10.1522C12.9845 9.97661 15.0845 7.77424 15.0845 5.08475ZM8.30487 5.08475C7.55707 5.08475 6.94894 4.47661 6.94894 3.72881C6.94894 2.98102 7.55707 2.37288 8.30487 2.37288C9.05267 2.37288 9.6608 2.98102 9.6608 3.72881C9.6608 4.47661 9.05267 5.08475 8.30487 5.08475Z"
                        fill="#171717"
                    />
                </svg>
                {{ item.address }}
            </li>
        </ul>
    </div>
</template>
<script>
export default {
    data() {
        return {
            isOpen: false,
            selectedItem: null
        };
    },
    props: ['options' , 'color' , 'fullText'],
    computed: {
        customStyle(){
            return `fill : ${this.color}`;
        }
    },
    methods: {
        toggleDropdown() {
            this.isOpen = !this.isOpen;
        },
        selectItem(item) {
            this.selectedItem = item;
            this.$emit('selectedItem', item);
            this.isOpen = false;
        }
    }
};
</script>
<style scoped lang="scss">
$primary-color: #021DA5;
.dropdownn {
    position: relative;
    display: inline-block;
}

button {
    color: $primary-color;
    border: none;
    padding: 10px;
    cursor: pointer;
    .fillSVG{
        fill: $primary-color;
    }
}
button:hover, button:focus, button:active, button.active {
    color: #fff;
    background-color: $primary-color;
    .fillSVG {
        fill: #fff !important;
    }
}


.dropdownn-menu {
    position: absolute;
    bottom: 55px;
    left: 0;
    background-color: #fff;
    border: 1px solid #e2e2e2;
    list-style: none;
    padding: 0;
    margin: 0;
    z-index: 20;
    width: 200px;
    height: 150px;
    overflow-y: scroll;
    white-space: nowrap;
    overflow-x: hidden;
    text-overflow: ellipsis;
}

.dropdownn-menu li {
    padding: 10px;
    cursor: pointer;
}

.dropdownn-menu li:hover {
    background-color: #f0f0f0;
}

.scrollbar::-webkit-scrollbar {
    width: 12px;
}

.scrollbar::-webkit-scrollbar-track {
    border-radius: 10px;
    background-color: #fcfcfc;
}

.scrollbar::-webkit-scrollbar-thumb {
    border-radius: 10px;
    background-color: #dce2f9;
}

.text-small {
    font-size: x-small;
}



#my-svg:hover path {
    fill: #3399ff;
    /* Change to your desired hover color */
}
</style>
