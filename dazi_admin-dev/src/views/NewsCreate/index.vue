<template src="./template.html"></template>

<script>
import { CreateNewsData } from "@/api/page";
import FroalaEditor from "@/components/FroalaEditor/";
export default {
  name: "NewsCreate",
  components: {
    FroalaEditor,
  },
  data() {
    return {
      news_data: {
        news_id: 0,
        title: "",
        content: "",
      },
    };
  },
  methods: {
    // 新增前檢查
    UpdateData() {
      let error = "";
      if (this.news_data.title == "") {
        error += "- 請輸入文章標題 <br>";
      }
      if (error == "") {
        this.CreateNews();
      } else {
        error = "無法儲存文章請修正以下問題：<br>" + error;
        this.$store.commit("SetDialog", { content: error, status: true });
      }
    },
    // 取消新增，返回列表
    CancelEdit() {
      this.$router.push("/news");
    },
    // 初始化文章資料
    GetNewsData() {
      this.news_data = Object.assign(
        {},
        {
          news_id: 0,
          title: "",
          content: "",
        }
      );
    },
    // 新增文章
    CreateNews() {
      CreateNewsData(this.news_data).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "文章已新增",
          });
          this.$router.push("/news");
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