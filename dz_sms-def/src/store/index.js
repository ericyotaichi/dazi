import Vue from "vue";
import Vuex from "vuex";

Vue.use(Vuex);

export default new Vuex.Store({
  state: {
    alert: {
      status: false,
      icon: "",
      content: "",
    },
    dialog: {
      title: "",
      content: "",
      status: false,
    },
    user_data: {
      account: "",
      member_id: -1,
      new_time: "",
      name: "",
      password: "",
      status: "",
      up_time: "",
      points: "",
    },
    payment: {
      Credit: "信用卡/銀聯卡",
      ATM: "ATM轉帳",
      CVS: "超商代碼繳費",
      Custom: "人工審核",
    },
    status_color: {
      W: "text-yellow-500",
      Y: "text-green-500",
      N: "text-red-500",
    },
    login_status: false,
    loading: 0,
  },
  mutations: {
    SetAlert(state, { status, icon, content }) {
      state.alert.status = status;
      state.alert.icon = icon;
      state.alert.content = content;
    },
    SetLoginStatus(state, action) {
      state.login_status = action;
    },
    SetDialog(state, { title = "", content = "", status }) {
      state.dialog.title = title;
      state.dialog.content = content;
      state.dialog.status = status;
    },
    SetUserData(state, data) {
      state.user_data = data;
    },
    SetLoading(state, action) {
      state.loading + action < 0
        ? (state.loading = 0)
        : (state.loading += action);
    },
  },
  actions: {},
  modules: {},
});
