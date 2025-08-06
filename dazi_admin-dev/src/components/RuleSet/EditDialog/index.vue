<template src='./template.html'></template>

<script>
import { UpdateRuleData } from "@/api/rule";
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
        MessageRuleID: "",
        NumberCount: "",
        OnlyEnglish: "N",
        Point: "",
        PreCode: "",
        Title: "",
      },
      defaultItem: {
        MessageRuleID: "",
        NumberCount: "",
        OnlyEnglish: "N",
        Point: "",
        PreCode: "",
        Title: "",
      },
      status_array: [
        {
          label: "是",
          value: "Y",
        },
        {
          label: "否",
          value: "N",
        },
      ],
      rules: {
        required: (value) => !!value || "此欄位不得留空",
      },
    };
  },
  methods: {
    // 開啟視窗，設定資料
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
    Reset(item = this.defaultItem) {
      this.editedItem = Object.assign({}, item);
      this.editedIndex = -1;
      this.$nextTick(() => {
        this.$refs.create_form.reset();
      });
    },
    // 更新扣點規則
    UpdateData() {
      this.$refs.create_form.validate();
      this.$nextTick(() => {
        if (this.create_valid) {
          UpdateRuleData(this.editedItem).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功更新規則",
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