<template>
  <div class="custom-select">
    <div class="select-header">
      <label>{{ label }}</label>
      <input
        v-if="searchable"
        v-model="searchTerm"
        @input="filterOptions"
        class="search-input"
        placeholder="Search"
      />
      <div class="buttons">
        <button v-if="isMultiple" @click="selectAll" class="small-button">
          Select All
        </button>
        <button
          v-if="isMultiple && hasSelectedOptions"
          class="small-button"
          @click="deselectAll"
        >
          Deselect All
        </button>
      </div>
    </div>
    <div class="select-dropdown">
      <ul>
        <li
          v-for="option in filteredOptions"
          :key="option.value"
          @click="toggleOption(option)"
          :class="{ selected: isSelected(option) }"
        >
          {{ option.label }}
        </li>
      </ul>
    </div>
  </div>
</template>

<script>
export default {
  name: "SelectBox",
  props: {
    label: {
      type: String,
      default: "",
    },
    options: {
      type: Array,
      default: () => [],
    },
    isMultiple: {
      type: Boolean,
      default: false,
    },
    searchable: {
      type: Boolean,
      default: false,
    },
    selected_value:{
      type: Array,
      default: () => [],
    }
  },
  data() {
    return {
      selected: this.isMultiple ? this.selected_value : null,
      searchTerm: "",
    };
  },
  computed: {
    filteredOptions() {
      if (!this.searchable) {
        return this.options;
      }

      const term = this.searchTerm.toString().toLowerCase();
      return this.options.filter((option) => {
        const label = String(option.label).toLowerCase();
        return label.includes(term);
      });
    },

    hasSelectedOptions() {
      return this.selected && this.selected.length > 0;
    },
  },
  methods: {
    toggleOption(option) {
      if (this.isMultiple) {
        const index = this.selected.indexOf(option.value);
        if (index === -1) {
          this.selected.push(option.value);
        } else {
          this.selected.splice(index, 1);
        }
      } else {
        this.selected = option.value;
      }

      this.$emit("input", this.selected); // Emit the updated selection
    },
    isSelected(option) {
      return this.isMultiple
        ? this.selected.includes(option.value)
        : this.selected === option.value;
    },
    selectAll() {
      if (this.isMultiple) {
        this.selected = this.filteredOptions.map((option) => option.value);
        this.$emit("input", this.selected); // Emit the updated selection
      }
    },
    deselectAll() {
      if (this.isMultiple) {
        this.selected = [];
        this.$emit("input", this.selected); // Emit the updated selection
      }
    },
    filterOptions() {
      // You can debounce this function to improve performance
      this.$emit("input", this.selected);
    },
  },
};
</script>
<style scoped>
.custom-select {
  position: relative;
  width: 300px;
}

.select-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background-color: #f5f5f5;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
  margin-bottom: 10px;
}

.search-input {
  flex-grow: 1;
  margin-right: 10px;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.select-dropdown {
  border: 1px solid #ccc;
  border-radius: 4px;
  max-height: 200px;
  overflow-y: auto;
  background-color: #fff;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
}

li {
  padding: 10px;
  border-bottom: 1px solid #ddd;
  cursor: pointer;
  transition: background-color 0.3s ease-in-out;
}

li:last-child {
  border-bottom: none;
}

.selected {
  background-color: #007bff;
  color: #fff;
}

.selected:hover {
  background-color: #0056b3;
}

.buttons {
  display: flex;
  align-items: center;
}

button {
  margin-left: 10px;
  background-color: #007bff;
  color: #fff;
  border: none;
  border-radius: 4px;
  padding: 8px 16px;
  cursor: pointer;
  transition: background-color 0.3s ease-in-out;
}

button:hover {
  background-color: #0056b3;
}

.small-button {
  font-size: 12px;
  padding: 6px 10px; /* Adjust the padding to control the button size */
}
</style>
