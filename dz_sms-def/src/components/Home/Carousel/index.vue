<template src='./template.html'></template>

<script>
export default {
  name: "HomeCarousel",
  props: {
    carousel_data: Array,
  },
  data() {
    return {
      carousel_interval: null,
      carousel_active: 0,
    };
  },
  methods: {
    ChangeCarousel(index) {
      clearInterval(this.carousel_interval);
      this.carousel_active = index;
      this.carousel_interval = setInterval(() => {
        this.carousel_active == this.carousel_data.length - 1
          ? (this.carousel_active = 0)
          : (this.carousel_active += 1);
      }, 5000);
    },
    PrevCarousel() {
      this.carousel_active == 0
        ? (this.carousel_active = this.carousel_data.length - 1)
        : (this.carousel_active -= 1);
      clearInterval(this.carousel_interval);
      this.carousel_interval = setInterval(() => {
        this.carousel_active == this.carousel_data.length - 1
          ? (this.carousel_active = 0)
          : (this.carousel_active += 1);
      }, 5000);
    },
    NextCarousel() {
      this.carousel_active == this.carousel_data.length - 1
        ? (this.carousel_active = 0)
        : (this.carousel_active += 1);
      clearInterval(this.carousel_interval);
      this.carousel_interval = setInterval(() => {
        this.carousel_active == this.carousel_data.length - 1
          ? (this.carousel_active = 0)
          : (this.carousel_active += 1);
      }, 5000);
    },
  },
};
</script>