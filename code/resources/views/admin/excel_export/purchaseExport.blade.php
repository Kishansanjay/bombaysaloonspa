<?php 
    libxml_use_internal_errors(true);
    ini_set("include_path", '../../../home/msquarebeauty/php:' . ini_get("include_path") );
?>
<table>
    <thead>
    <tr>
        <th></th>
        <th></th>
    </tr>
    </thead>
    <tbody>
        <tr>
            <td></td>
            <td></td>
        </tr>
        <tr>

            <td colspan="6" style="text-align: center; font-size: 16px;"><b>Purchase Order</b></td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td style="font-size: 12px;"><b>MERCHANT SQUARE</b></td>

        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td>1234 HEAVEN STRESS, BEVERLY UNITED STATE</td>
            <td></td>
            <td></td>
            <td>PO Number</td>
            <td><b>{{ $data[0]->prefix }}{{ $data[0]->po_no }}</b></td>

        </tr>
        <tr>
            <td></td>
            <td>PHONE: (800) 0123 4567 890</td>
            <td></td>
            <td></td>
            <td>Date</td>
            <td><b><?php echo date("d-m-Y",strtotime($data[0]->po_date)); ?></b></td>

        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>Buyer</td>
            <td><b>MERCHANT SQUARE</b></td>

        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td style="font-size: 12px; background-color: #00b0e8;"><b>Vendor Details</b></td>
            <td></td>
            <td></td>
            <td style="font-size: 12px; background-color: #00b0e8;"><b>Ship To</b></td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td><?php $vendor = \App\DaxitHelper\helper::getData($data[0]->vendor_id,"tb_vendor"); echo strtoupper($vendor[0]->vendor_name); ?></td>
            <td></td>
            <td></td>
            <td>MERCHANT SQUARE</td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td><?php echo $vendor[0]->billing_address; ?></td>
            <td></td>
            <td></td>
            <td>1234 HEAVEN STRESS,</td>
        </tr>
        <tr>
            <td></td>
            <td><?php echo $vendor[0]->city; ?></td>
            <td></td>
            <td></td>
            <td>BEVERLY UNITED STATE</td>
        </tr>
        <tr>
            <td></td>
            <td><?php echo $vendor[0]->state; ?></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td align="left"><?php echo $vendor[0]->pincode; ?></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td><?php echo "Phone No: ".$vendor[0]->mobile; ?></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td style="border:3px solid black; font-size: 11px;"><b>SR NO</b></td>
            <td style="border:3px solid black; font-size: 11px; text-align: center"><b>PARTICULAR/PRODUCTS</b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b>QUANTITY</b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b>UNIT PRICE</b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b>TAX</b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b>TOTAL PRICE</b></td>
        </tr>
        <?php
            $pdetail = json_decode($data[0]->pdetail);
            $i=1;
            $rows=10;
            $tot=0;
            foreach ($pdetail->data as $dt){
            $qty = preg_replace("/[^0-9]/", '', $dt->qty);
            $rate = preg_replace("/[^0-9]/", '', $dt->rate);
            $amount = (float)$qty*(float)$rate;
            if($dt->tax==""||$dt->tax==null){
                $taxamount = 0;
            }else{
                $taxamount = preg_replace("/[^0-9]/", '', $dt->tax);
            }
            $taxAmt = (float)$amount*(float)$taxamount/100;
            $AfterTax = (float)$amount + (float)$taxAmt;
            $prod = \App\DaxitHelper\helper::getProductName($dt->product);
        ?>
        <tr>
            <td style="border:3px solid black; font-size: 11px; text-align: center"><b><?php echo $i;  ?></b></td>
            <td style="border:3px solid black; font-size: 11px;"><b><?php echo $prod[0]->ProductName; ?></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b><?php echo $dt->qty; ?></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b><?php echo $dt->rate." $"; ?></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b><?php if($taxamount==0){}else{ echo $taxamount." $"; } ?></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b><?php echo $AfterTax." $"; ?></b></td>
        </tr>
        <?php
              $tot+=($AfterTax);
              $i++;
            }
            $rows=$rows-$i;
            for($j=1;$j<=$rows;$j++){
        ?>
        <tr>
            <td style="border:3px solid black; font-size: 11px; text-align: center"><b><?php   ?></b></td>
            <td style="border:3px solid black; font-size: 11px; text-align: center"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b></b></td>
        </tr>
        <?php
            }
        ?>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td style="border:3px solid black; font-size: 11px; text-align: center"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; text-align: center"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b>Sub Total</b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b><?php echo $tot." $"; ?></b></td>
        </tr>
        <tr>
            <td style="border:3px solid black; font-size: 11px; text-align: center"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; text-align: center"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b></b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%"><b>Grand Total</b></td>
            <td style="border:3px solid black; font-size: 11px; width: 18%; background-color: #00cc66;"><b><?php echo $tot." $"; ?></b></td>
        </tr>
        <tr><td></td></tr><tr><td></td></tr>
        <tr>
            <?php for($j=1;$j<=6;$j++){ ?>
            <td style="border-top: 1px solid black;"></td>
            <?php } ?>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>Authorised By</td>
        </tr>
        <tr><td></td></tr>
    </tbody>
</table>