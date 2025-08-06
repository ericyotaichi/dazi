<template src="./template.html"></template>

<script>
import { GetProductData, UpdateProductDataSort } from "@/api/product";
import CreateDialog from "@/components/Programs/CreateDialog/index";
import EditDialog from "@/components/Programs/EditDialog/index";
import DeleteDialog from "@/components/Programs/DeleteDialog/index";
import ViewDialog from "@/components/Programs/ViewDialog/index";
import Draggable from "vuedraggable";
export default {
  name: "Programs",
  components: {
    CreateDialog,
    EditDialog,
    DeleteDialog,
    ViewDialog,
    Draggable,
  },
  data() {
    return {
      loading: false,
      status_filter: "All",
      key_word: "",
      headers: [
        { text: "", value: "" },
        { text: "方案標題", value: "Title" },
        { text: "敘述", value: "Content" },
        { text: "價格", value: "Price" },
        { text: "點數", value: "Point" },
        { text: "含稅", value: "includeTax", width: 200 },
        { text: "動作", value: "actions", sortable: false },
      ],
      footer_props: {
        "items-per-page-text": "每頁顯示",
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
      program_data: [],
      refresh_count: 0,
    };
  },

  methods: {
    // 讀取點數方案
    LoadData() {
      this.program_data = [];
      this.loading = true;
      GetProductData().then((res) => {
        this.loading = false;
        if (res.code == 200) {
          let tmp_program_data = res.Data;
          tmp_program_data = tmp_program_data.sort((a, b) => {
            return parseInt(a.Seq) - parseInt(b.Seq);
          });
          this.program_data = tmp_program_data;
          this.SortCheck(this.program_data);
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 更新排序
    UpdateSort(data) {
      const sort_array = [];
      data.forEach((item, item_index) => {
        sort_array.push({
          ID: parseInt(item.ProductID),
          Seq: item_index + 1,
        });
      });
      UpdateProductDataSort(sort_array).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功更新方案排序",
          });
          this.LoadData();
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Msg,
          });
        }
      });
    },
    // 檢查排序
    SortCheck(data) {
      let ifSort = true;
      data.forEach((item, item_index) => {
        item.Seq == item_index + 1 ? "" : (ifSort = false);
      });
      !ifSort ? this.UpdateSort(data) : "";
    },
    // 拖曳排序事件
    SortProduct(val) {
      let tmp_item = Object.assign({}, this.program_data[val.moved.oldIndex]);
      this.program_data.splice(val.moved.oldIndex, 1);
      this.program_data.splice(val.moved.newIndex, -1, tmp_item);
      this.SortCheck(this.program_data);
    },
    // 開啟新增方案視窗
    OpenCreate() {
      this.$refs.CreateDialog.Open();
    },
    // 開啟刪除方案視窗
    OpenDelete(item) {
      this.$refs.DeleteDialog.Open(item);
    },
    // 開啟編輯方案視窗
    OpenEdit(item) {
      this.$refs.EditDialog.Open(item);
    },
    // 開啟方案詳細視窗
    OpenView(item) {
      this.$refs.ViewDialog.Open(item);
    },
  },
  computed: {
    table_data() {
      let data = JSON.parse(JSON.stringify(this.program_data));
      if (this.status_filter != "All") {
        data = data.filter((item) => item.includeTax == this.status_filter);
      }

      if (this.key_word != "") {
        data = data.filter((item) => {
          return (
            item.Title.indexOf(this.key_word) != -1 ||
            item.Content.indexOf(this.key_word) != -1
          );
        });
      }

      return data;
    },
  },
  filters: {
    status(val) {
      if (val == "Y") {
        return "已啟用";
      } else if (val == "N") {
        return "已停用";
      } else if (val == "All") {
        return "全部";
      }
    },
    payment(val) {
      let result = {
        ATM: "ATM",
        Credit: "信用卡 / 銀聯卡",
        CVS: "超商代碼繳費",
      };
      return result[val];
    },
  },
  created() {
    this.LoadData();
  },
};
</script>

<style >
.page__grab-icon {
  cursor: grab;
}
</style>