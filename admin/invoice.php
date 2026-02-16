<div class="flex justify-between mb-10">
            <div class="w-1/2 pr-4">
                <p class="text-xs font-bold text-black uppercase mb-1 border-b border-black inline-block pb-1">Kepada Yth:</p>
                <h3 class="text-lg font-bold text-black uppercase mt-2"><?= $order['customer_name'] ?></h3>
                <p class="text-sm text-black mt-1"><?= $order['customer_address'] ?></p>
                <p class="text-sm text-black font-mono mt-1 font-bold"><?= $order['customer_phone'] ?></p>
            </div>
            <div class="w-1/2 pl-4 text-right">
                <p class="text-xs font-bold text-black uppercase mb-1 border-b border-black inline-block pb-1">Detail Pesanan:</p>
                <p class="text-md font-bold text-black mt-2">Tgl Order: <?= $tgl_indo ?></p>
                
                <?php if($order['delivery_date']): ?>
                    <div class="mt-2 pt-2 border-t border-gray-400 inline-block">
                        <p class="text-xs text-gray-600 uppercase">Jadwal Kirim:</p>
                        <p class="text-sm font-bold text-black">
                            <?= date('d F Y', strtotime($order['delivery_date'])) ?>
                        </p>
                        <p class="text-sm font-bold text-black">
                            Pukul <?= date('H:i', strtotime($order['delivery_time'])) ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>