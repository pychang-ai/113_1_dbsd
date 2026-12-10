<?php

/**
 * Cart: A very simple PHP cart library.
 *
 * Copyright (c) 2017 Sei Kan
 *
 * Distributed under the terms of the MIT License.
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright  2017 Sei Kan <seikan.dev@gmail.com>
 * @license    http://www.opensource.org/licenses/mit-license.php The MIT License
 *
 * @see       https://github.com/seikan/Cart
 */
class Cart  // 宣告購物車Cart類別
{
	/**
	 * An unique ID for the cart.
	 *
	 * @var string
	 */
	protected $cartId;  // 購物車的唯一識別碼

	/**
	 * Maximum item allowed in the cart.
	 *
	 * @var int
	 */
	protected $cartMaxItem = 0;  // 購物車最多商品數(0表示不限制)

	/**
	 * Maximum quantity of a item allowed in the cart.
	 *
	 * @var int
	 */
	protected $itemMaxQuantity = 0;  // 每項商品最多數量(0表示不限制)

	/**
	 * Enable or disable cookie.
	 *
	 * @var bool
	 */
	protected $useCookie = false;  // 是否使用cookie儲存購物車

	/**
	 * A collection of cart items.
	 *
	 * @var array
	 */
	private $items = [];  // 儲存購物車商品的陣列

	/**
	 * Initialize cart.
	 *
	 * @param array $options
	 */
	public function __construct($options = [])  // 建構子: 傳入設定選項陣列
	{
		if (!session_id()) {  // 如果還沒有啟用交談期
			session_start();  // 啟用交談期(session)
		}

		if (isset($options['cartMaxItem']) && preg_match('/^\d+$/', $options['cartMaxItem'])) {  // 有設定最多商品數且是正整數
			$this->cartMaxItem = $options['cartMaxItem'];  // 指定最多商品數
		}

		if (isset($options['itemMaxQuantity']) && preg_match('/^\d+$/', $options['itemMaxQuantity'])) {  // 有設定每項商品最多數量且是正整數
			$this->itemMaxQuantity = $options['itemMaxQuantity'];  // 指定每項商品最多數量
		}

		if (isset($options['useCookie']) && $options['useCookie']) {  // 有設定使用cookie
			$this->useCookie = true;  // 改用cookie儲存
		}

		$this->cartId = md5((isset($_SERVER['HTTP_HOST'])) ? $_SERVER['HTTP_HOST'] : 'SimpleCart') . '_cart';  // 用主機名稱的MD5雜湊值產生購物車ID

		$this->read();  // 從session或cookie讀取購物車內容
	}

	/**
	 * Get items in  cart.
	 *
	 * @return array
	 */
	public function getItems()  // 取得購物車所有商品
	{
		return $this->items;  // 傳回商品陣列
	}

	/**
	 * Check if the cart is empty.
	 *
	 * @return bool
	 */
	public function isEmpty()  // 檢查購物車是否是空的
	{
		return empty(array_filter($this->items));  // 過濾掉空項目後是否為空陣列
	}

	/**
	 * Get the total of item in cart.
	 *
	 * @return int
	 */
	public function getTotalItem()  // 取得購物車的商品項數
	{
		$total = 0;  // 計數器初值為0

		foreach ($this->items as $items) {  // 走訪每一個商品編號
			foreach ($items as $item) {  // 走訪同編號的每一項商品
				++$total;  // 項數加一
			}
		}

		return $total;  // 傳回商品項數
	}

	/**
	 * Get the total of item quantity in cart.
	 *
	 * @return int
	 */
	public function getTotalQuantity()  // 取得購物車商品的總數量
	{
		$quantity = 0;  // 總數量初值為0

		foreach ($this->items as $items) {  // 走訪每一個商品編號
			foreach ($items as $item) {  // 走訪同編號的每一項商品
				$quantity += $item['quantity'];  // 累加商品數量
			}
		}

		return $quantity;  // 傳回總數量
	}

	/**
	 * Get the sum of a attribute from cart.
	 *
	 * @param string $attribute
	 *
	 * @return int
	 */
	public function getAttributeTotal($attribute = 'price')  // 計算指定屬性的總和(預設是價格)
	{
		$total = 0;  // 總和初值為0

		foreach ($this->items as $items) {  // 走訪每一個商品編號
			foreach ($items as $item) {  // 走訪同編號的每一項商品
				if (isset($item['attributes'][$attribute])) {  // 如果商品有這個屬性
					$total += $item['attributes'][$attribute] * $item['quantity'];  // 累加 屬性值 x 數量
				}
			}
		}

		return $total;  // 傳回總和
	}

	/**
	 * Remove all items from cart.
	 */
	public function clear()  // 清空購物車
	{
		$this->items = [];  // 商品陣列設為空陣列
		$this->write();  // 寫回session或cookie
	}

	/**
	 * Check if a item exist in cart.
	 *
	 * @param string $id
	 * @param array  $attributes
	 *
	 * @return bool
	 */
	public function isItemExists($id, $attributes = [])  // 檢查商品是否已在購物車中
	{
		$attributes = (is_array($attributes)) ? array_filter($attributes) : [$attributes];  // 屬性不是陣列就轉成陣列

		if (isset($this->items[$id])) {  // 購物車中有這個商品編號
			$hash = md5(json_encode($attributes));  // 將屬性轉成JSON後計算雜湊值
			foreach ($this->items[$id] as $item) {  // 走訪同編號的每一項商品
				if ($item['hash'] == $hash) {  // 雜湊值相同表示是同一項商品
					return true;  // 找到了, 傳回true
				}
			}
		}

		return false;  // 沒找到, 傳回false
	}

	/**
	 * Get one item from cart
	 *
	 * @param string $id
	 * @param string $hash
	 *
	 * @return array
	 */
	public function getItem($id, $hash = null)  // 從購物車取得一項商品
	{
		if($hash){  // 有指定雜湊值
			$key = array_search($hash, array_column($this->items[$id], 'hash'));  // 在同編號商品中搜尋此雜湊值的位置
			if($key !== false)  // 有找到
				return $this->items[$id][$key];  // 傳回找到的商品
			return false;  // 沒找到傳回false
		}
		else  // 否則(沒有指定雜湊值)
			return reset($this->items[$id]);  // 傳回同編號的第一項商品
	}

	/**
	 * Add item to cart.
	 *
	 * @param string $id
	 * @param int    $quantity
	 * @param array  $attributes
	 *
	 * @return bool
	 */
	public function add($id, $quantity = 1, $attributes = [])  // 新增商品到購物車
	{
		$quantity = (preg_match('/^\d+$/', $quantity)) ? $quantity : 1;  // 數量不是正整數就設為1
		$attributes = (is_array($attributes)) ? array_filter($attributes) : [$attributes];  // 屬性不是陣列就轉成陣列
		$hash = md5(json_encode($attributes));  // 計算屬性的雜湊值

		if (count($this->items) >= $this->cartMaxItem && $this->cartMaxItem != 0) {  // 超過最多商品數就不能新增
			return false;  // 傳回false表示新增失敗
		}

		if (isset($this->items[$id])) {  // 購物車中已有這個商品編號
			foreach ($this->items[$id] as $index => $item) {  // 走訪同編號的每一項商品
				if ($item['hash'] == $hash) {  // 屬性相同表示是同一項商品
					$this->items[$id][$index]['quantity'] += $quantity;  // 增加數量
					$this->items[$id][$index]['quantity'] = ($this->itemMaxQuantity < $this->items[$id][$index]['quantity'] && $this->itemMaxQuantity != 0) ? $this->itemMaxQuantity : $this->items[$id][$index]['quantity'];  // 數量不能超過每項商品最多數量

					$this->write();  // 寫回session或cookie

					return true;  // 傳回true表示新增成功
				}
			}
		}

		$this->items[$id][] = [  // 新增一筆新商品到陣列
			'id'         => $id,  // 商品編號
			'quantity'   => ($quantity > $this->itemMaxQuantity && $this->itemMaxQuantity != 0) ? $this->itemMaxQuantity : $quantity,  // 數量(不能超過最多數量)
			'hash'       => $hash,  // 屬性的雜湊值
			'attributes' => $attributes,  // 商品屬性(價格、書名等)
		];  // 新商品陣列結束

		$this->write();  // 寫回session或cookie

		return true;  // 傳回true表示新增成功
	}

	/**
	 * Update item quantity.
	 *
	 * @param string $id
	 * @param int    $quantity
	 * @param array  $attributes
	 *
	 * @return bool
	 */
	public function update($id, $quantity = 1, $attributes = [])  // 更新購物車中商品的數量
	{
		$quantity = (preg_match('/^\d+$/', $quantity)) ? $quantity : 1;  // 數量不是正整數就設為1

		if ($quantity == 0) {  // 數量是0
			$this->remove($id, $attributes);  // 就直接刪除這項商品

			return true;  // 傳回true
		}

		if (isset($this->items[$id])) {  // 購物車中有這個商品編號
			$hash = md5(json_encode(array_filter($attributes)));  // 計算屬性的雜湊值

			foreach ($this->items[$id] as $index => $item) {  // 走訪同編號的每一項商品
				if ($item['hash'] == $hash) {  // 找到同一項商品
					$this->items[$id][$index]['quantity'] = $quantity;  // 更新數量
					$this->items[$id][$index]['quantity'] = ($this->itemMaxQuantity < $this->items[$id][$index]['quantity'] && $this->itemMaxQuantity != 0) ? $this->itemMaxQuantity : $this->items[$id][$index]['quantity'];  // 數量不能超過每項商品最多數量

					$this->write();  // 寫回session或cookie

					return true;  // 傳回true表示更新成功
				}
			}
		}

		return false;  // 找不到商品, 傳回false
	}

	/**
	 * Remove item from cart.
	 *
	 * @param string $id
	 * @param array  $attributes
	 *
	 * @return bool
	 */
	public function remove($id, $attributes = [])  // 從購物車刪除商品
	{
		if (!isset($this->items[$id])) {  // 購物車中沒有這個商品編號
			return false;  // 傳回false
		}

		if (empty($attributes)) {  // 沒有指定屬性
			unset($this->items[$id]);  // 刪除此編號的所有商品

			$this->write();  // 寫回session或cookie

			return true;  // 傳回true表示刪除成功
		}
		$hash = md5(json_encode(array_filter($attributes)));  // 計算屬性的雜湊值

		foreach ($this->items[$id] as $index => $item) {  // 走訪同編號的每一項商品
			if ($item['hash'] == $hash) {  // 找到同一項商品
				unset($this->items[$id][$index]);  // 刪除這項商品
				$this->items[$id] = array_values($this->items[$id]);  // 重新排列陣列索引

				$this->write();  // 寫回session或cookie

				return true;  // 傳回true表示刪除成功
			}
		}

		return false;  // 找不到商品, 傳回false
	}

	/**
	 * Destroy cart session.
	 */
	public function destroy()  // 銷毀購物車
	{
		$this->items = [];  // 清空商品陣列

		if ($this->useCookie) {  // 使用cookie時
			setcookie($this->cartId, '', -1);  // 將cookie設為過期來刪除
		} else {  // 否則(使用session)
			unset($_SESSION[$this->cartId]);  // 刪除session中的購物車資料
		}
	}

	/**
	 * Read items from cart session.
	 */
	private function read()  // 私用方法: 讀取購物車內容
	{
		$this->items = ($this->useCookie) ? json_decode((isset($_COOKIE[$this->cartId])) ? $_COOKIE[$this->cartId] : '[]', true) : json_decode((isset($_SESSION[$this->cartId])) ? $_SESSION[$this->cartId] : '[]', true);  // 從cookie或session讀取JSON並轉回陣列
	}

	/**
	 * Write changes into cart session.
	 */
	private function write()  // 私用方法: 寫入購物車內容
	{
		if ($this->useCookie) {  // 使用cookie時
			setcookie($this->cartId, json_encode(array_filter($this->items)), time() + 604800, "/");  // 轉成JSON存入cookie, 保存7天
		} else {  // 否則(使用session)
			$_SESSION[$this->cartId] = json_encode(array_filter($this->items));  // 轉成JSON存入session
		}
	}
}