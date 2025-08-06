<template src='./template.html'></template>

<script>
import { CreateRuleData } from "@/api/rule";
export default {
  name: "RuleCreateDialog",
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
    // 開啟視窗
    Open() {
      this.dialog = true;
      this.Reset();
    },
    // 關閉視窗
    Close() {
      this.dialog = false;
      this.Reset();
    },
    // 初始化資量
    Reset() {
      this.editedItem = Object.assign({}, this.defaultItem);
      this.editedIndex = -1;
      this.$nextTick(() => {
        this.$refs.create_form.reset();
      });
    },
    // 新增扣點規則
    CreateFormValidate() {
      this.$refs.create_form.validate();
      this.$nextTick(() => {
        if (this.create_valid) {
          CreateRuleData(this.editedItem).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功新增規則",
              });
            } else {
              this.$store.commit("SetSnackBar", {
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