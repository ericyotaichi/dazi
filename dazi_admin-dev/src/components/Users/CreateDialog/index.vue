<template src="./template.html"></template>

<script>
import { CreateAdminUserData } from "@/api/account";
export default {
  name: "UserCreateDialog",
  props: {
    loading: {
      type: Boolean,
    },
  },
  data() {
    return {
      dialog: false,
      create_valid: false,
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
    // 開啟視窗，初始化資料
    Open() {
      this.dialog = true;
      this.Reset();
    },
    // 關閉視窗，初始化資料
    Close() {
      this.dialog = false;
      this.Reset();
    },
    // 初始化資料
    Reset() {
      this.editedItem = Object.assign({}, this.defaultItem);
      this.editedIndex = -1;
      this.$nextTick(() => {
        this.$refs.create_form.reset();
      });
    },
    // 新增管理員帳號
    CreateFormValidate() {
      this.$refs.create_form.validate();
      this.$nextTick(() => {
        if (this.create_valid) {
          CreateAdminUserData(this.editedItem).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功新增後台帳號",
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
