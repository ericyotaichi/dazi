<template src="./template.html"></template>

<script>
import { UpdateAdminUserData } from "@/api/account";
export default {
  name: "UserEditDialog",
  props: {
    loading: {
      type: Boolean,
    },
  },
  data() {
    return {
      dialog: false,
      edit_valid: false,
      editedItem: {
        Nickname: "",
        Account: "",
        Password: "",
        Status: "Y",
      },
      defaultItem: {
        Name: "",
        Account: "",
        Password: "",
        Status: "Y",
      },
      rules: {
        required: (value) => !!value || "此欄位不得留空",
      },
    };
  },
  methods: {
    // 開啟視窗
    Open(item) {
      this.dialog = true;
      this.Reset(item);
    },
    // 關閉視窗
    Close() {
      this.dialog = false;
      this.Reset();
    },
    // 初始化資料
    Reset(item = {}) {
      this.$nextTick(() => {
        this.$refs.edit_form.reset();
        this.editedItem = Object.assign(this.defaultItem, item);
        this.editedIndex = -1;
      });
    },
    // 更新管理員資料
    EditFormValidate() {
      this.$refs.edit_form.validate();
      this.$nextTick(() => {
        if (this.edit_valid) {
          UpdateAdminUserData(this.editedItem).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功更新後台帳號",
              });
            } else {
              this.$store.commit("SetDialog", {
                status: true,
                content: res.Msg,
              });
            }
          });
        }
      });
    },
  },
};
</script>
