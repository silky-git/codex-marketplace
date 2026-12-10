/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */
require("../../../../../resources/assets/js/bootstrap.js");
import Vue from "vue";
import DashboardPlugin from "../../../../../resources/assets/js/plugins/dashboard-plugin.js";
import { addDays, format } from "date-fns";
import { setPromiseTimeout, getQueryVariable } from "../../../../../resources/assets/js/plugins/functions.js";
import Global from "../../../../../resources/assets/js/mixins/global.js";
import Form from "../../../../../resources/assets/js/plugins/form.js";
import BulkAction from "../../../../../resources/assets/js/plugins/bulk-action.js";
import AkauntingModalAddNew from "../../../../../resources/assets/js/components/AkauntingModalAddNew.vue";
import Money from "../../../../../resources/assets/js/components/AkauntingMoney.vue";

// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: "#main-body",

    mixins: [Global],

    components: { AkauntingModalAddNew, Money },


    data: function () {
        return {
            form: new Form("employee"),
            bulk_action: new BulkAction("employees/employees"),
            can_login: !1,
            benefit: { modal: !1, title: "", message: "", html: "" },
            benefit_html: "",
            edit_benefit: {
                modal: !1,
                title: "",
                message: "",
                html: "",
            },
            edit_benefit_html: "",
            show_benefit: {
                modal: !1,
                title: "",
                message: "",
                html: "",
            },
            show_benefit_html: "",
            deduction: { modal: !1, title: "", message: "", html: "" },
            deduction_html: "",
            edit_deduction: {
                modal: !1,
                title: "",
                message: "",
                html: "",
            },
            edit_deduction_html: "",
            show_deduction: { modal: !1, title: "", html: "" },
            show_deduction_html: "",
        };
    },
    mounted: function () {
        this.form.create_user = !1;
    },
    methods: {
        onModalAddNew: function (t) {
            var n = this,
                i = {
                    modal: !1,
                    url: t,
                    title: "",
                    html: "",
                    buttons: {},
                };
            Promise.resolve(window.axios.get(i.url))
                .then(function (t) {
                    t.data.success &&
                        ((i.show = !0),
                        (i.title = t.data.title),
                        (i.html = t.data.html),
                        (i.buttons = t.data.buttons),
                        (n.component = e.default.component(
                            "add-new-component",
                            function (e, t) {
                                e({
                                    template:
                                        '<div id="dynamic-add-new-modal-component"><akaunting-modal-add-new modal-dialog-class="max-w-screen-lg" :show="modal.show" :buttons="modal.buttons" :title="modal.title" :message="modal.html" :is_component=true @submit="onSubmit" @cancel="onCancel"></akaunting-modal-add-new></div>',
                                    mixins: [to.Z],
                                    data: function () {
                                        return { form: {}, modal: i };
                                    },
                                    methods: {
                                        onSubmit: function (e) {
                                            this.$emit("submit", e),
                                                e.submit();
                                        },
                                        onCancel: function () {
                                            (this.modal.show = !1),
                                                (this.modal.html =
                                                    null);
                                        },
                                    },
                                });
                            }
                        )));
                })
                .catch(function (e) {
                    n.errors.push(e);
                });
        },
        onCanLogin: function (e) {
            var t = this;
            return e.target.checked
                ? this.form.email
                    ? (axios
                          .get(url + "/auth/users/autocomplete", {
                              params: {
                                  column: "email",
                                  value: this.form.email,
                              },
                          })
                          .then(function (e) {
                              return e.data.errors
                                  ? e.data.data
                                      ? (t.form.errors.set("email", {
                                            0: e.data.data,
                                        }),
                                        !1)
                                      : ((t.can_login = !0),
                                        (t.form.create_user = !0),
                                        !0)
                                  : e.data.error
                                  ? (t.$notify({
                                        message: e.data.message,
                                        timeout: 0,
                                        icon: "fas fa-bell",
                                        type: "warning",
                                    }),
                                    !1)
                                  : e.data.success
                                  ? (t.form.errors.set("email", {
                                        0: can_login_errors.email,
                                    }),
                                    (t.can_login = !1),
                                    (t.form.create_user = !1),
                                    !1)
                                  : void 0;
                          })
                          .catch(function (e) {}),
                      !1)
                    : (this.form.errors.set("email", {
                          0: can_login_errors.valid,
                      }),
                      (this.can_login = !1),
                      (this.form.create_user = !1),
                      !1)
                : (this.form.errors.clear("email"),
                  (this.can_login = !1),
                  (this.form.create_user = !1),
                  !1);
        },
        onBenefit: function (t, n) {
            var i = this;
            this.benefit.title = n;
            var r = this.benefit;
            axios
                .get(
                    url +
                        "/payroll/modals/employees/" +
                        t +
                        "/benefit/create"
                )
                .then(function (t) {
                    (r.modal = !0),
                        (r.html = t.data.html),
                        (i.benefit_html = e.default.component(
                            "add-new-component",
                            function (e, t) {
                                e({
                                    template:
                                        '<div><akaunting-modal-add-new :show="benefit.modal" @submit="onSubmit" @cancel="benefit.modal = false" :buttons="benefit.buttons" :title="benefit.title" :is_component=true :message="benefit.html"></akaunting-modal-add-new></div>',
                                    components: {
                                        AkauntingModalAddNew: so.Z,
                                        AkauntingSelect: lo.Z,
                                    },
                                    data: function () {
                                        return { benefit: r };
                                    },
                                    methods: {
                                        onSubmit: function (e) {
                                            this.$emit("submit", e),
                                                e.submit();
                                        },
                                    },
                                });
                            }
                        ));
                })
                .catch(function (e) {
                    i.errors.push(e);
                })
                .finally(function () {});
        },
        onEditBenefit: function (t, n) {
            var i = this;
            this.edit_benefit.title = n;
            var r = this.edit_benefit;
            axios
                .get(
                    url +
                        "/payroll/modals/employees/benefit/" +
                        t +
                        "/edit"
                )
                .then(function (t) {
                    (r.modal = !0),
                        (r.html = t.data.html),
                        (i.edit_benefit_html = e.default.component(
                            "add-new-component",
                            function (e, t) {
                                e({
                                    template:
                                        '<div><akaunting-modal-add-new :show="edit_benefit.modal" @submit="onSubmit" @cancel="edit_benefit.modal = false" :buttons="edit_benefit.buttons" :title="edit_benefit.title" :is_component=true :message="edit_benefit.html"></akaunting-modal-add-new></div>',
                                    mixins: [to.Z],
                                    components: {
                                        AkauntingSelect: lo.Z,
                                    },
                                    data: function () {
                                        return { edit_benefit: r };
                                    },
                                    methods: {
                                        onSubmit: function (e) {
                                            this.$emit("submit", e),
                                                e.submit();
                                        },
                                    },
                                });
                            }
                        ));
                })
                .catch(function (e) {
                    i.errors.push(e);
                })
                .finally(function () {});
        },
        onShowBenefit: function (t, n) {
            var i = this;
            this.show_benefit.title = n;
            var r = this.show_benefit;
            axios
                .get(url + "/payroll/modals/employees/benefit/" + t)
                .then(function (t) {
                    (r.modal = !0),
                        (r.html = t.data.html),
                        (i.show_benefit_html = e.default.component(
                            "add-new-component",
                            function (e, t) {
                                e({
                                    template:
                                        '<div><akaunting-modal :show="show_benefit.modal" @cancel="show_benefit.modal = false"  :title="show_benefit.title" :message="show_benefit.html"><template #card-footer><span></span></template></akaunting-modal></div>',
                                    components: {
                                        AkauntingModal: uo.Z,
                                    },
                                    data: function () {
                                        return { show_benefit: r };
                                    },
                                });
                            }
                        ));
                })
                .catch(function (e) {
                    i.errors.push(e);
                })
                .finally(function () {});
        },
        onDeduction: function (t, n) {
            var i = this;
            this.deduction.title = n;
            var r = this.deduction;
            axios
                .get(
                    url +
                        "/payroll/modals/employees/" +
                        t +
                        "/deduction/create"
                )
                .then(function (t) {
                    (r.modal = !0),
                        (r.html = t.data.html),
                        (i.deduction_html = e.default.component(
                            "add-new-component",
                            function (e, t) {
                                e({
                                    template:
                                        '<div><akaunting-modal-add-new :show="deduction.modal" @submit="onSubmit" @cancel="deduction.modal = false" :buttons="deduction.buttons" :title="deduction.title" :is_component=true :message="deduction.html"></akaunting-modal-add-new></div>',
                                    components: {
                                        AkauntingModalAddNew: so.Z,
                                        AkauntingSelect: lo.Z,
                                    },
                                    data: function () {
                                        return { deduction: r };
                                    },
                                    methods: {
                                        onSubmit: function (e) {
                                            this.$emit("submit", e),
                                                e.submit();
                                        },
                                    },
                                });
                            }
                        ));
                })
                .catch(function (e) {
                    i.errors.push(e);
                })
                .finally(function () {});
        },
        onEditDeduction: function (t, n) {
            var i = this;
            this.edit_deduction.title = n;
            var r = this.edit_deduction;
            axios
                .get(
                    url +
                        "/payroll/modals/employees/deduction/" +
                        t +
                        "/edit"
                )
                .then(function (t) {
                    (r.modal = !0),
                        (r.html = t.data.html),
                        (i.edit_deduction_html = e.default.component(
                            "add-new-component",
                            function (e, t) {
                                e({
                                    template:
                                        '<div><akaunting-modal-add-new :show="edit_deduction.modal" @submit="onSubmit" @cancel="edit_deduction.modal = false" :buttons="edit_deduction.buttons" :title="edit_deduction.title" :is_component=true :message="edit_deduction.html"></akaunting-modal-add-new></div>',
                                    mixins: [to.Z],
                                    components: {
                                        AkauntingSelect: lo.Z,
                                    },
                                    data: function () {
                                        return { edit_deduction: r };
                                    },
                                    methods: {
                                        onSubmit: function (e) {
                                            this.$emit("submit", e),
                                                e.submit();
                                        },
                                    },
                                });
                            }
                        ));
                })
                .catch(function (e) {
                    i.errors.push(e);
                })
                .finally(function () {});
        },
        onShowDeduction: function (t, n) {
            var i = this;
            this.show_deduction.title = n;
            var r = this.show_deduction;
            axios
                .get(url + "/payroll/modals/employees/deduction/" + t)
                .then(function (t) {
                    (r.modal = !0),
                        (r.html = t.data.html),
                        (i.show_deduction_html = e.default.component(
                            "add-new-component",
                            function (e, t) {
                                e({
                                    template:
                                        '<div><akaunting-modal :show="show_deduction.modal" @cancel="show_deduction.modal = false" :title="show_deduction.title" :message="show_deduction.html"><template #card-footer><span></span></template></akaunting-modal></div>',
                                    components: {
                                        AkauntingModal: uo.Z,
                                    },
                                    data: function () {
                                        return { show_deduction: r };
                                    },
                                });
                            }
                        ));
                })
                .catch(function (e) {
                    i.errors.push(e);
                })
                .finally(function () {});
        },
    },

});
