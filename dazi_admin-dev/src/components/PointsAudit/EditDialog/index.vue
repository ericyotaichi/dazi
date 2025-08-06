<template src='./template.html'></template>

<script>
import { UpdateOrderData } from "@/api/product";
export default {
  name: "PointAuditEditDialog",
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
        ProductOrderID: 0,
        Remark: "",
        Status: "Y",
      },
      defaultItem: {
        ProductOrderID: 0,
        Remark: "",
        Status: "Y",
      },
      status_array: [
        {
          label: "已審核通過",
          value: "Y",
        },
        {
          label: "已婉拒",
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
    Open(item) {
      this.dialog = true;
      this.Reset(item.ProductOrderID);
    },
    // 關閉視窗
    Close() {
      this.dialog = false;
      this.Reset();
    },
    // 重置資料
    Reset(id = 0) {
      this.$nextTick(() => {
        this.$refs.create_form.reset();
        this.editedItem = Object.assign({}, this.defaultItem);
        this.editedItem.ProductOrderID = id;
      });
    },
    // 更新訂單資料
    UpdateData() {
      this.$refs.create_form.validate();
      this.$nextTick(() => {
        if (this.create_valid) {
          UpdateOrderData(this.editedItem).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功手動審核",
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
  watch: {
    dialog(val) {
      this.create_valid = true;
      val || this.Close();
    },
  },
};
</script>