<template src="./template.html"></template>

<script>
import {
  GetCarousel,
  CreateCarousel,
  UpdateCarousel,
  UpdateCarouselSort,
} from "@/api/page";
import draggable from "vuedraggable";
import DeleteDialog from "@/components/Carousel/DeleteDialog";
import ImageShow from "@/components/Carousel/ImageShowDialog";
export default {
  name: "HomeCarousel",
  components: {
    draggable,
    DeleteDialog,
    ImageShow,
  },
  data() {
    return {
      carousel_data: [],
      edit_item: null,
    };
  },
  methods: {
    // 取得輪播圖資料
    GetCarouselData() {
      GetCarousel().then((res) => {
        if (res.code == 200) {
          const tmp_carousel_data = res.Data;
          // 將圖片URL更新為完整URL
          tmp_carousel_data.forEach((item) => {
            item.Image = process.env.VUE_APP_IMAGE_URL + item.Image;
          });
          // 依照排序值排序
          tmp_carousel_data.sort((a, b) => {
            return a.Seq - b.Seq;
          });
          this.carousel_data = tmp_carousel_data;
          // 檢查排序
          this.CheckSort();
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Msg,
          });
        }
      });
    },
    // 新增輪播圖
    async CreateCarouselData(files) {
      if (files.length > 0) {
        const image = await this.$GetArrayBuffer(files[0]);
        CreateCarousel(image).then((res) => {
          if (res.code == 200) {
            this.$store.commit("SetSnackBar", {
              status: true,
              content: "已成功更新圖片",
            });
            this.GetCarouselData();
          } else {
            this.$store.commit("SetDialog", {
              status: true,
              content: res.Msg,
            });
          }
        });
      }
    },
    // 更新輪播圖
    async UpdateCarouselData(files) {
      if (files.length > 0) {
        const image = await this.$GetArrayBuffer(files[0]);
        UpdateCarousel(
          this.edit_item.CarouselID,
          this.edit_item.Seq,
          image
        ).then((res) => {
          if (res.code == 200) {
            this.$store.commit("SetSnackBar", {
              status: true,
              content: "已成功更新圖片",
            });
            this.GetCarouselData();
          } else {
            this.$store.commit("SetDialog", {
              status: true,
              content: res.Msg,
            });
          }
        });
      }
    },
    // 更新排序
    UpdateSort() {
      const sort_data = [];
      this.carousel_data.forEach((item, item_index) => {
        sort_data.push({
          ID: item.CarouselID,
          Seq: item_index + 1,
        });
      });
      UpdateCarouselSort(sort_data).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功更新排序",
          });
          this.GetCarouselData();
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Msg,
          });
        }
      });
    },
    // 檢查排序
    CheckSort() {
      let if_sort = true;
      this.carousel_data.forEach((item, item_index) => {
        item.Seq == item_index + 1 ? "" : (if_sort = false);
      });
      if_sort == false ? this.UpdateSort() : "";
    },
    // 開啟圖片檢視視窗
    OpenImageShow(index) {
      this.$refs.ImageShow.Open(index);
    },
    // 觸發新增檔案事件
    OpenUpload() {
      this.$refs.ImageUpload.click();
    },
    // 觸發更新檔案事件
    OpenEdit(item) {
      this.edit_item = item;
      this.$refs.ImageEditUpload.click();
    },
    // 開始刪除視窗
    OpenDelete(item) {
      this.$refs.DeleteDialog.Open(item.CarouselID);
    },
  },
  created() {
    this.GetCarouselData();
  },
};
</script>
<style>
.image_card {
  transition: opacity 0.4s ease-in-out;
  cursor: grab;
}

.img_card_control {
  background-color: rgba(0, 0, 0, 0.541);
  transition: opacity 0.4s ease-in-out;
  opacity: 0;
}
.img_card_control.show {
  opacity: 1;
}

.show-btns {
  color: rgba(255, 255, 255, 1) !important;
}
</style>