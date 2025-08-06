import Vue from "vue";
import Vuex from "vuex";

Vue.use(Vuex);
var loading_timer = null;

export default new Vuex.Store({
  state: {
    main_snackbar: {
      status: false,
      content: "",
    },
    main_dialog: {
      status: false,
      content: "",
    },
    main_loading: -1,
    image_url: process.env.VUE_APP_IMAGE_URL,
    delete_data_dialog: false,
  },
  mutations: {
    SetSnackBar(state, item) {
      state.main_snackbar.status = item.status;
      state.main_snackbar.content = item.content;
    },
    SetDialog(state, item) {
      state.main_dialog.status = item.status;
      state.main_dialog.content = item.content;
    },
    SetLoading(state, action) {
      loading_timer == null ? "" : clearTimeout(loading_timer);
      if (action) {
        state.main_loading += 1;
      } else {
        loading_timer = setTimeout(() => {
          state.main_loading = -1;
        }, 200);
      }
    },
    SetDeleteData(state, action) {
      state.delete_data_dialog = action;
    },
  },
  actions: {},
  modules: {},
});
