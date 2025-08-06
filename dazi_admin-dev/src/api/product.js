import { get, post } from "@/common/request";

export function GetProductData() {
  return get("admin/product/get");
}
export function CreateProductData(data) {
  return post("admin/product/create", { Data: data });
}
export function UpdateProductData(data) {
  return post("admin/product/update", { Data: data });
}
export function UpdateProductDataSort(data) {
  return post("admin/product/seq", data);
}
export function DeleteProductData(id) {
  return get("admin/product/del/" + id);
}

// 訂單相關
export function GetOrderData() {
  return get("admin/product/order/get");
}
export function UpdateOrderData(data) {
  return post("admin/product/order/audit", { Data: data });
}
