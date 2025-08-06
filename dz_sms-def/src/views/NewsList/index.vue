<template src="./template.html"></template>

<script>
import Pageination from "@/components/NewsList/Pagination/index";
import { GetNewsData } from "@/api/page.js";
export default {
  name: "NewsList",
  components: {
    Pageination,
  },
  data() {
    return {
      news_data: [],
      data_per_page: 10,
    };
  },
  methods: {
    GetNewsData() {
      GetNewsData().then((res) => {
        if (res.code == 200) {
          let tmp_data = res.Data;
          tmp_data.forEach((item) => {
            item.Content =
              item.Content.replace(/<\/?[^>]+(>|$)/g, "").slice(0, 70) + "...";
          });
          this.news_data = tmp_data;
          if (this.news_data.length > 0 && this.page_data.length <= 0) {
            this.$ReturnErrorPage();
          } else {
            this.$PageInit(this, "最新消息 | 大力簡訊 | 商務簡訊平台");
          }
        }
      });
    },
  },
  created() {
    this.GetNewsData();
  },
  watch: {
    page_data() {
      if (this.news_data.length > 0 && this.page_data.length <= 0) {
        this.$ReturnErrorPage();
      }
    },
  },
  computed: {
    total_pages() {
      return Math.ceil(this.news_data.length / this.data_per_page);
    },
    page_data() {
      let now_page = this.$route.params.page;
      return this.news_data.slice(
        now_page * this.data_per_page - this.data_per_page,
        now_page * this.data_per_page - 1
      );
    },
  },
};
</script>
