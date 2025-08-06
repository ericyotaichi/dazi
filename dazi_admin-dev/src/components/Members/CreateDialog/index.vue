<template src='./template.html'></template>

<script>
import { CreateMemberData } from "@/api/member";
export default {
  name: "MemberCreateDialog",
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
        NickName: "",
        Account: "",
        Password: "",
        Status: "Y",
      },
      defaultItem: {
        NickName: "",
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
    // 打開視窗
    Open() {
      this.dialog = true;
      this.Reset();
    },
    // 關閉視窗
    Close() {
      this.dialog = false;
      this.Reset();
    },
    // 重置資料
    Reset() {
      this.$nextTick(() => {
        this.$refs.create_form.reset();
        this.editedItem = Object.assign({}, this.defaultItem);
      });
    },
    // 新增會員資料
    CreateFormValidate() {
      this.$refs.create_form.validate();
      this.$nextTick(() => {
        if (this.create_valid) {
          CreateMemberData(this.editedItem).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功新增會員",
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