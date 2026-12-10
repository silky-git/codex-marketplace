<template>
  <div>
      <nav aria-label="Progress">
          <ol role="list" class="flex mb-10">
              <li class="w-1/4">
                <span class="flex flex-col pr-6">
                  <span
                  :class="[{'bg-schemePrimary-blue': active_state > 0}, {'bg-schemePrimary-blue': active_state == 0}]"
                   class="w-full h-1 text-transparent bg-gray-300 rounded-xl">Text</span>
                  <span :class="[{'font-bold': active_state == 0}, {'font-bold': active_state > 0}]" class="mt-2 text-sm font-normal">{{ translations.company.title }}</span>
                </span>
              </li>

              <li class="w-1/4">
                  <span class="flex flex-col px-3">
                    <span
                     :class="[{'bg-schemePrimary-blue': active_state > 1}, {'bg-schemePrimary-blue': active_state == 1}]"
                     class="w-full h-1 text-transparent bg-gray-300 rounded-xl">Text</span>
                  <span :class="[{'font-bold': active_state == 1}, {'font-bold': active_state > 1}]" class="mt-2 text-sm font-normal">{{ translations.currencies.title }}</span>
                </span>
              </li>

              <li class="w-1/4">
                <span class="flex flex-col px-3">
                  <span
                  :class="[{'bg-schemePrimary-blue': active_state > 2}, {'bg-schemePrimary-blue': active_state == 2}]"
                  class="w-full h-1 text-transparent bg-gray-300 rounded-xl">Text</span>
                  <span :class="[{'font-bold': active_state == 2}, {'font-bold': active_state > 2}]" class="mt-2 text-sm font-normal">{{ translations.taxes.title }}</span>
              </span>
              </li>

              <li class="w-1/4">
                <span class="flex flex-col pl-6">
                  <span
                  :class="[{'bg-schemePrimary-blue': active_state == 3}]"
                   class="w-full h-1 text-transparent bg-gray-300 rounded-xl">Text</span>
                  <span :class="[{'font-bold': active_state == 3}]" class="mt-2 text-sm font-normal">{{ translations.finish.title }}</span>
              </span>
              </li>
          </ol>
      </nav>
  </div>
</template>

<script>
  export default {
      name: "Steps",

      components: {},

      props: {
          active_state: {
              type: [Boolean, String, Number],
          }
      },

      created() {
          this.translations = wizard_translations;
      },

      data() {
          return {
              translations: {
                  company: {},
                  currencies: {},
                  taxes: {},
                  finish: {},
              },
          };
      },
  };
</script>
