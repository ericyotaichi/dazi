<template src="./template.html"></template>
<script>
// @ is an alias to /src
import Carousel from "@/components/Home/Carousel/index.vue";
import LoginForm from "@/components/Home/LoginForm/index.vue";
import NewsList from "@/components/Home/NewsList/index.vue";
import Document from "@/components/Home/Document/index.vue";
import PriceCard from "@/components/Home/PriceCard/index.vue";
import APIService from "@/components/Home/APIService/index.vue";
import { getHomePageData } from "@/api/page";

export default {
  name: "Home",
  components: {
    Carousel,
    LoginForm,
    NewsList,
    Document,
    PriceCard,
    APIService,
  },
  data() {
    return {
      meta_data: null,
      carousel_data: null,
      news_data: null,
    };
  },
  methods: {
    GetPageData() {
      getHomePageData().then((res) => {
        this.carousel_data = res[0].Data;
        this.news_data = res[1].Data;
        this.$PageInit(this);
      });
    },
  },
  created() {
    this.GetPageData();
  },
};
</script>
