<template src="./template.html"></template>

<script>
import { GetNewsData, UpdateNewsData } from "@/api/page";
import FroalaEditor from "@/components/FroalaEditor/";
export default {
  name: "NewsEdit",
  components: {
    FroalaEditor,
  },
  data() {
    return {
      news_data: {
        news_id: 0,
        title: "",
        description: "",
      },
    };
  },
  methods: {
    // 更新前檢查
    UpdateData() {
      let error = "";
      if (this.news_data.title == "") {
        error += "- 請輸入文章標題 <br>";
      }
      if (error == "") {
        this.UpdateNews();
      } else {
        error = "無法儲存文章請修正以下問題：<br>" + error;
        this.$store.commit("SetDialog", { content: error, status: true });
      }
    },
    // 取標編輯，返回列標
    CancelEdit() {
      this.$router.push("/news");
    },
    // 取得文章資料
    GetNewsData() {
      GetNewsData().then((res) => {
        if (res.code == 200) {
          const news_list_data = res.Data;
          const tmp_news_data = news_list_data.filter(
            (item) => item.NewsID == this.$route.params.id
          )[0];
          this.news_data = Object.assign(
            {},
            {
              news_id: tmp_news_data.NewsID,
              title: tmp_news_data.Title,
              content: tmp_news_data.Content,
            }
          );
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Msg,
          });
        }
      });
    },
    // 更新文章資料
    UpdateNews() {
      UpdateNewsData(this.news_data).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "文章已更新",
          });
          this.GetNewsData();
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Msg,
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