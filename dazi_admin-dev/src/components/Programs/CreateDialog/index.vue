<template src='./template.html'></template>

<script>
import { CreateProductData } from "@/api/product";
export default {
  name: "ProgramCreateDialog",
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
        allowPayment: [],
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
    // 開始視窗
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
      this.editedItem = Object.assign({}, this.defaultItem);
      this.editedIndex = -1;
      this.$nextTick(() => {
        this.$refs.create_form.reset();
      });
    },
    // 新增方案
    CreateFormValidate() {
      this.$refs.create_form.validate();

      this.$nextTick(() => {
        if (this.create_valid) {
          const create_data = Object.assign({}, this.editedItem);
          create_data.allowPayment = create_data.allowPayment.join();

          CreateProductData(create_data).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功新增方案",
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