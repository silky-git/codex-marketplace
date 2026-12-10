<template>
    <div>
        <div id="reportrange" @click="isOptionsExpanded = !isOptionsExpanded" @blur="isOptionsExpanded = false"
            class="cursor-pointer flex items-center justify-center px-5 py-2 h-10 bg-white w-full border border-gray-200 rounded-lg">
            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true"
                class="h-4 w-4 transform transition-transform rot duration-200 ease-in-out mx-1 text-schemeSecondary-green"
                :class="isOptionsExpanded ? '-rotate-12' : 'rotate-0'">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z">
                </path>
            </svg>
            <span class="mx-1 text-sm"> Date </span>
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"
                class="h-4 w-4 transform transition-transform duration-200 ease-in-out mx-1"
                :class="isOptionsExpanded ? 'rotate-180' : 'rotate-0'">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </div>
    </div>
</template>
<script>
export default {
    name: "reportrange",
    props: ['default_option'],
    data() {
        return {
            isOptionsExpanded: false,
        };
    },
    watch: {
        default_option: {
            handler(value) {
                if (value != 'undefined') {
                    this.dateRange();
                }

            }
        }
    },
    mounted() {
        this.dateRange();
    },
    methods: {
        dateRange() {
            var self = this;
            var start = self.default_option.from ? moment(self.default_option.from) : moment().startOf('month');
            var end = self.default_option.to ? moment(self.default_option.to) : moment();
            function cb(start, end) {
                self.$emit("changeFilter", start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));
            }
            $("#reportrange").daterangepicker(
                {
                    startDate: start,
                    endDate: end,
                    ranges: {
                        Today: [moment(), moment()],
                        Yesterday: [
                            moment().subtract(1, "days"),
                            moment().subtract(1, "days"),
                        ],
                        "Last 7 Days": [moment().subtract(6, "days"), moment()],
                        "Last 30 Days": [moment().subtract(29, "days"), moment()],
                        "This Month": [
                            moment().startOf("month"),
                            moment().endOf("month"),
                        ],
                        "Last Month": [
                            moment().subtract(1, "month").startOf("month"),
                            moment().subtract(1, "month").endOf("month"),
                        ],
                    },
                },
                cb
            )

        }
    }
};
</script>
