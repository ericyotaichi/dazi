<template src="./template.html"></template>

<script>
import { GetNewsData, UpdateNewsDataSort } from "@/api/page";
import DeleteDialog from "@/components/News/DeleteDialog/index";
import ListShow from "@/components/News/ListShow/index";
export default {
  name: "News",
  components: {
    DeleteDialog,
    ListShow,
  },
  data() {
    return {
      filter_data: {
        status: "all",
      },
      news_data: null,
      key_word: "",
    };
  },
  methods: {
    // 開啟刪除文章視窗
    OpenDeleteDialog(id) {
      this.$refs.DeleteDialog.Open(id);
    },
    // 取得文章資料
    GetNewsData() {
      GetNewsData().then((res) => {
        if (res.code == 200) {
          const tmp_news_data = res.Data;
          tmp_news_data.sort((a, b) => {
            return a.Seq - b.Seq;
          });
          this.news_data = tmp_news_data;
          this.CheckSort();
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 檢查排序
    CheckSort() {
      let is_sort = true;
      this.news_data.forEach((item, item_index) => {
        item.Seq == item_index + 2 ? "" : (is_sort = false);
      });
      is_sort ? "" : this.UpdateNewsSort();
    },
    // 更新排序
    UpdateNewsSort() {
      let sort_data = [];
      this.news_data.forEach((item, item_index) => {
        sort_data.push({
          ID: item.NewsID,
          Seq: item_index + 2,
        });
      });
      UpdateNewsDataSort(sort_data).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            content: "已成功更新排序",
            status: true,
          });
          this.GetNewsData();
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
  },
  created() {
    this.GetNewsData();
  },
};
</script>

<style >
.searchbar .filter_btn {
  height: 40px !important;
  border-radius: 5px 0 0 5px;
  border-right: 0px;
  border-color: #888;
}
.searchbar .searchtext .v-input__control .v-input__slot {
  border-radius: 0px 5px 5px 0px;
}
.searchbar .display_btn {
  height: 40px !important;
}
.opacity-0 {
  opacity: 0;
}
</style>