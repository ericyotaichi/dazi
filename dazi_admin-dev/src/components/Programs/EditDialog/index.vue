<template src='./template.html'></template>

<script>
import { UpdateProductData } from "@/api/product";
export default {
  name: "ProgramEditDialog",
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
        Title: "",
        Content: "",
        Point: "",
        Price: "",
        includeTax: "N",
        Seq: 0,
        allowPayment: [],
      },
      defaultItem: {
        Title: "",
        Content: "",
        Point: "",
        Price: "",
        includeTax: "N",
        Seq: 0,
        allowPayment: "",
      },
      tax_array: [
        {
          label: "含稅",
          value: "Y",
        },
        {
          label: "未稅",
          value: "N",
        },
      ],
      payment_array: [
        {
          label: "ATM",
          value: "ATM",
        },
        {
          label: "信用卡",
          value: "Credit",
        },
        {
          label: "超商繳費",
          value: "CVS",
        },
      ],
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
    // 重置資料
    Reset(data = this.defaultItem) {
      this.$nextTick(() => {
        this.$refs.create_form.reset();
        this.editedItem = Object.assign({}, data);
        this.editedItem.allowPayment = this.editedItem.allowPayment.split(",");
      });
    },
    // 更新方案
    UpdateData() {
      this.$refs.create_form.validate();
      this.$nextTick(() => {
        if (this.create_valid) {
          const update_data = Object.assign({}, this.editedItem);
          update_data.allowPayment = update_data.allowPayment.join();
          UpdateProductData(update_data).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功更新方案",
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