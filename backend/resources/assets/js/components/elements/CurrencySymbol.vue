<template>
    <span v-html="svgIcon" :class="['svg-icon', sizeClass]"></span>
  </template>

  <script>
  export default {
    name: "CurrencySymbol",
    props: {
      size: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg'].includes(value)
      }
    },
    data() {
      return {
        svgIcon: "",
      };
    },
    computed: {
      sizeClass() {
        return {
          'sm': 'svg-sm',
          'md': 'svg-md',
          'lg': 'svg-lg'
        }[this.size];
      }
    },
    mounted() {
      fetch("/public/images/icons/sar-symbol.svg")
        .then((res) => res.text())
        .then((svg) => {
          this.svgIcon = svg;
        })
        .catch((err) => {
          console.error("Failed to load SVG:", err);
        });
    },
  };
  </script>

  <style lang="scss" scoped>
  .svg-icon {
    display: inline-flex;
    align-items: center;

    // Size variants
    &.svg-sm {
      width: 0.6rem;
      height: 0.6rem;
    }

    &.svg-md {
      width: 0.8rem;
      height: 0.8rem;
    }

    &.svg-lg {
      width: 1.5rem;
      height: 1.5rem;
    }
  }
  </style>
