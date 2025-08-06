<template src="./template.html"></template>

<script>
import { GetNewsData } from "@/api/page.js";
export default {
  name: "NewsPage",
  data() {
    return {
      news_data: null,
    };
  },
  methods: {
    GetNewsData() {
      GetNewsData().then((res) => {
        if (res.code == 200) {
          let news_data = res.Data.filter(
            (item) => item.NewsID == this.$route.params.id
          );

          if (news_data.length > 0) {
            this.news_data = news_data[0];
            const desc = this.news_data.Content.replace(/<[^>]+>/g, "").slice(
              0,
              200
            );

            this.$PageInit(
              this,
              this.news_data.Title + " | 大力簡訊 | 商務簡訊平台",
              desc
            );
          } else {
            this.$ReturnErrorPage();
          }
        }
      });
    },
  },
  created() {
    this.GetNewsData();
  },
};
</script>

<style lang="scss" scoped>
#NewsPage {
  .main_content {
    a {
      color: rgba(59, 130, 246);
    }
  }
}
</style>