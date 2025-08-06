<template src='./template.html'></template>

<script>
import { UpdateMemberData } from "@/api/member";
export default {
  name: "MemberEditDialog",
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
        MemberID: 0,
        Nickname: "",
        Account: "",
        Password: "",
        Status: "Y",
        MessageAttrStatus: "N",
        ContactMax: 0,
        ContactGroupMax: 0,
        MessageTemplateMax: 0,
      },
      defaultItem: {
        MemberID: 0,
        Nickname: "",
        Account: "",
        Password: "",
        Status: "Y",
        MessageAttrStatus: "N",
        ContactMax: 0,
        ContactGroupMax: 0,
        MessageTemplateMax: 0,
      },
      status_array: [
        {
          label: "已啟用",
          value: "Y",
        },
        {
          label: "已停用",
          value: "N",
        },
      ],
      rules: {
        required: (value) => !!value || "此欄位不得留空",
      },
    };
  },
  methods: {
    // 打開視窗
    Open(item) {
      this.dialog = true;
      this.Reset(item);
    },
    // 關閉視窗
    Close() {
      this.dialog = false;
      this.Reset();
    },
    // 重置資料
    Reset(data = this.defaultItem) {
      this.$nextTick(() => {
        this.$refs.create_form.reset();
        this.editedItem = Object.assign({}, data);
      });
    },
    // 更新會員資料
    UpdateData() {
      this.$refs.create_form.validate();
      this.$nextTick(() => {
        if (this.create_valid) {
          UpdateMemberData(this.editedItem).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功更新會員",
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